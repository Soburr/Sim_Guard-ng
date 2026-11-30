<?php

namespace App\Console\Commands;

use App\Jobs\ProcessKeepAliveTopupJob;
use App\Models\MonitoredSim;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RunKeepAliveChecks extends Command
{
    protected $signature = 'sims:keep-alive';

    protected $description = 'Dispatch automated ₦50 airtime top-ups for due keep-alive SIMs and flag low balances';

    public function handle(): int
    {
        $dueSims = MonitoredSim::query()
            ->where('mode', 'keep_alive')
            ->whereNotNull('next_rga_due_at')
            ->where('next_rga_due_at', '<=', now())
            ->get();

        foreach ($dueSims as $sim) {
            ProcessKeepAliveTopupJob::dispatch($sim->id);
        }

        $this->info("Dispatched {$dueSims->count()} keep-alive top-up job(s).");

        $upcomingLowBalance = MonitoredSim::query()
            ->with('user.wallet')
            ->where('mode', 'keep_alive')
            ->whereBetween('next_rga_due_at', [now(), now()->addDays(7)])
            ->get()
            ->filter(function (MonitoredSim $sim): bool {
                $balance = $sim->user?->wallet?->balance_kobo ?? 0;

                return $balance < ProcessKeepAliveTopupJob::TOTAL_CHARGE_KOBO;
            });

        foreach ($upcomingLowBalance as $sim) {
            Log::info('Upcoming keep-alive SIM has insufficient wallet balance', [
                'sim_id' => $sim->id,
                'user_id' => $sim->user_id,
                'due_at' => $sim->next_rga_due_at?->toDateTimeString(),
            ]);
        }

        return self::SUCCESS;
    }
}