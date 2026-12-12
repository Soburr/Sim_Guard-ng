<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMonitoredSimRequest;
use App\Models\MonitoredSim;
use App\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use App\Jobs\ProcessKeepAliveTopupJob;
use App\Jobs\CheckSimStateJob;
use App\Support\NigerianPhone;
use Illuminate\Support\Facades\Cache;

class MonitoredSimController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $wallet = $user->getOrCreateWallet();

        $sims = $user->monitoredSims()
            ->with('bankLinks')
            ->latest()
            ->get()
            ->map(fn(MonitoredSim $sim) => [
                'id' => $sim->id,
                'label' => $sim->label,
                'phone_number' => $sim->phone_number,
                'local_number' => $sim->local_number,
                'telco' => $sim->telco,
                'mode' => $sim->mode,
                'status' => $sim->status,
                'days_remaining' => $sim->days_remaining,
                'next_rga_due_at' => $sim->next_rga_due_at?->format('M j, Y'),
                'last_probe_at' => $sim->last_probe_at?->diffForHumans(),
                'bank_links' => $sim->bankLinks,
            ]);

        $transactions = $wallet->transactions()
            ->latest()
            ->take(10)
            ->get()
            ->map(fn(WalletTransaction $tx) => [
                'id' => $tx->id,
                'reference' => $tx->reference,
                'type' => $tx->type,
                'amount_kobo' => $tx->amount_kobo,
                'description' => $tx->description,
                'status' => $tx->status,
                'created_at' => $tx->created_at->format('M j, Y · g:i A'),
            ]);

        return Inertia::render('Dashboard', [
            'sims' => $sims,
            'availableBanks' => config('nigerian_banks'),
            'hasEmergencyPhone' => filled($user->emergency_phone),
            'emergencyContact' => [
                'phone' => $user->emergency_phone ? '0' . substr($user->emergency_phone, 4) : '',
                'whatsapp' => (bool) $user->alert_via_whatsapp,
                'email' => (bool) $user->alert_via_email,
            ],
            'isMockWatchdog' => config('services.watchdog.driver') === 'mock',
            'wallet' => [
                'balance_kobo' => $wallet->balance_kobo,
                'topup_cost_kobo' => 10000, // ₦50 airtime + ₦50 service fee
            ],
            'transactions' => $transactions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $normalized = NigerianPhone::normalize((string) $request->input('phone_number'));

        $request->merge([
            'phone_number' => $normalized,
        ]);

        // Extract valid bank slugs whether config/nigerian_banks.php is associative or indexed
        $validBankCodes = collect(config('nigerian_banks'))
            ->map(fn($bank, $key) => is_array($bank) && isset($bank['code']) ? $bank['code'] : $key)
            ->values()
            ->all();

        $validated = $request->validate([
            'phone_number' => [
                'required',
                'regex:/^\+234(70|80|81|90|91)\d{8}$/',
                Rule::unique('monitored_sims', 'phone_number')->where('user_id', $request->user()->id),
            ],
            'telco' => ['required', Rule::in(['mtn', 'airtel', 'glo', '9mobile'])],
            'label' => ['nullable', 'string', 'max:60'],
            'mode' => ['required', Rule::in(['keep_alive', 'watchdog'])],
            'bank_codes' => ['required', 'array', 'min:1'],
            'bank_codes.*' => ['required', 'string', Rule::in($validBankCodes)],
        ], [
            'phone_number.regex' => 'Enter a valid 11-digit Nigerian mobile number.',
            'phone_number.unique' => 'This phone number is already in your SIM Vault.',
            'bank_codes.required' => 'Select at least one bank linked to this SIM.',
            'bank_codes.min' => 'Select at least one bank linked to this SIM.',
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $sim = $request->user()->monitoredSims()->create([
                'phone_number' => $validated['phone_number'],
                'telco' => $validated['telco'],
                'label' => $validated['label'] ?? null,
                'mode' => $validated['mode'],
                'status' => $validated['mode'] === 'keep_alive' ? 'active' : 'dormant',
                'next_rga_due_at' => $validated['mode'] === 'keep_alive' ? now()->addDays(120) : null,
            ]);

            foreach ($validated['bank_codes'] as $bankCode) {
                $sim->bankLinks()->create([
                    'bank_key' => $bankCode,
                ]);
            }
        });

        return back()->with('success', 'SIM added to your vault and USSD kill-switches armed.');
    }

    public function toggleMode(Request $request, MonitoredSim $sim): RedirectResponse
    {
        abort_unless($sim->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'mode' => ['required', Rule::in(['keep_alive', 'watchdog'])],
        ]);

        $newMode = $validated['mode'];

        // Only set a fresh 120-day timer if the SIM doesn't already have a future due date
        $nextDueAt = $sim->next_rga_due_at;
        if ($newMode === 'keep_alive' && (!$nextDueAt || $nextDueAt->isPast())) {
            $nextDueAt = now()->addDays(120);
        }

        $sim->update([
            'mode' => $newMode,
            'status' => $newMode === 'keep_alive' ? 'active' : 'dormant',
            'next_rga_due_at' => $nextDueAt,
        ]);

        return back()->with('success', "Switched {$sim->local_number} to " . str_replace('_', '-', $newMode) . ' mode.');
    }

    public function destroy(Request $request, MonitoredSim $sim): RedirectResponse
    {
        abort_unless($sim->user_id === $request->user()->id, 403);

        $sim->delete();

        return back()->with('success', 'SIM removed from vault.');
    }

    public function renewNow(Request $request, MonitoredSim $sim): RedirectResponse
    {
        abort_unless($sim->user_id === $request->user()->id, 403);

        if ($sim->mode !== 'keep_alive') {
            return back()->with('error', 'Switch this SIM to Keep-Alive mode before renewing.');
        }

        $wallet = $request->user()->getOrCreateWallet();

        if ($wallet->balance_kobo < ProcessKeepAliveTopupJob::TOTAL_CHARGE_KOBO) {
            return back()->with('error', 'Insufficient wallet balance. Fund at least ₦100 first.');
        }

        ProcessKeepAliveTopupJob::dispatch($sim->id, force: true);

        return back()->with(
            'success',
            "₦50 airtime keep-alive queued for {$sim->local_number}. Refresh in a few seconds to see the updated ledger.",
        );
    }

    public function updateEmergencyContact(Request $request): RedirectResponse
    {
        $normalized = NigerianPhone::normalize($request->input('emergency_phone'));

        $request->merge([
            'emergency_phone' => $normalized,
        ]);

        $validated = $request->validate([
            'emergency_phone' => ['required', 'regex:/^\+234(70|80|81|90|91)\d{8}$/'],
            'alert_via_whatsapp' => ['boolean'],
            'alert_via_email' => ['boolean'],
        ], [
            'emergency_phone.regex' => 'Enter a valid 11-digit active Nigerian number (e.g., 0803 123 4567).',
        ]);

        $request->user()->update([
            'emergency_phone' => $validated['emergency_phone'],
            'alert_via_whatsapp' => (bool) ($validated['alert_via_whatsapp'] ?? true),
            'alert_via_email' => (bool) ($validated['alert_via_email'] ?? true),
        ]);

        return back()->with('success', 'Emergency alert contact saved.');
    }

    public function simulateWakeup(Request $request, MonitoredSim $sim): RedirectResponse
    {
        abort_unless($sim->user_id === $request->user()->id, 403);
        abort_unless(config('services.watchdog.driver') === 'mock', 403);

        if ($sim->mode !== 'watchdog') {
            return back()->with('error', 'Switch this SIM to Watchdog mode first.');
        }

        Cache::put("watchdog_mock_state:{$sim->phone_number}", 'REACHABLE', 600);
        CheckSimStateJob::dispatch($sim->id);

        return back()->with(
            'success',
            "Simulated network wake-up queued for {$sim->local_number}. Refresh in a few seconds to view the alert.",
        );
    }

    public function resetAlert(Request $request, MonitoredSim $sim): RedirectResponse
    {
        abort_unless($sim->user_id === $request->user()->id, 403);

        Cache::forget("watchdog_mock_state:{$sim->phone_number}");

        $sim->update([
            'status' => $sim->mode === 'keep_alive' ? 'active' : 'dormant',
            'last_network_state' => null,
        ]);

        return back()->with('success', "Alert cleared for {$sim->local_number}.");
    }
}