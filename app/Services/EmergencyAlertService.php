<?php

namespace App\Services;

use App\Mail\SimWakeupAlertMail;
use App\Models\MonitoredSim;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmergencyAlertService
{
    public function dispatchWakeupAlerts(MonitoredSim $sim): void
    {
        $sim->loadMissing(['user', 'bankLinks']);
        $user = $sim->user;

        if (! $user) {
            return;
        }

        // 1. Always send urgent HTML Email
        if ($user->alert_via_email && $user->email) {
            try {
                Mail::to($user->email)->send(new SimWakeupAlertMail($sim));
            } catch (Throwable $e) {
                Log::error('Failed to send wakeup email alert', [
                    'sim_id' => $sim->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 2. Send Termii SMS & WhatsApp to the separate emergency phone
        if ($user->emergency_phone && filled(config('services.termii.api_key'))) {
            $message = $this->buildConciseTextAlert($sim);
            $recipient = ltrim($user->emergency_phone, '+');

            $this->sendTermiiMessage($recipient, $message, 'dnd'); // 'dnd' channel bypasses Nigerian DND blocks

            if ($user->alert_via_whatsapp) {
                $this->sendTermiiMessage($recipient, $message, 'whatsapp');
            }
        } else {
            Log::warning('Emergency SMS/WhatsApp skipped (missing emergency_phone or TERMII_API_KEY)', [
                'sim_id' => $sim->id,
                'user_id' => $user->id,
            ]);
        }
    }

    private function buildConciseTextAlert(MonitoredSim $sim): string
    {
        $codes = $sim->bankLinks
            ->map(fn ($link) => "{$link->bank_details['short_name']}: {$link->bank_details['ussd_block_code']}")
            ->implode(', ');

        return "SIMGUARD ALERT: Your dormant SIM {$sim->local_number} just reconnected to the network! "
            . "Block USSD immediately from any phone -> {$codes}";
    }

    private function sendTermiiMessage(string $toMsisdn, string $message, string $channel): void
    {
        try {
            $response = Http::baseUrl(config('services.termii.base_url'))
                ->acceptJson()
                ->timeout(15)
                ->post('/api/sms/send', [
                    'api_key' => config('services.termii.api_key'),
                    'to' => $toMsisdn,
                    'from' => config('services.termii.sender_id'),
                    'sms' => $message,
                    'type' => 'plain',
                    'channel' => $channel,
                ]);

            if (! $response->successful()) {
                Log::warning("Termii {$channel} alert returned non-200", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (Throwable $e) {
            Log::error("Termii {$channel} alert exception", [
                'error' => $e->getMessage(),
            ]);
        }
    }
}