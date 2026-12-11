<?php

namespace App\Console\Commands;

use App\Jobs\CheckSimStateJob;
use App\Models\MonitoredSim;
use Illuminate\Console\Command;

class PollWatchdogSims extends Command
{
    protected $signature = 'sims:poll-network';

    protected $description = 'Silently probe all dormant watchdog SIMs for network reactivation';

    public function handle(): int
    {
        $watchdogSims = MonitoredSim::query()
            ->where('mode', 'watchdog')
            ->where('status', '!=', 'compromised_woken_up')
            ->get();

        foreach ($watchdogSims as $sim) {
            CheckSimStateJob::dispatch($sim->id);
        }

        $this->info("Dispatched network probe for {$watchdogSims->count()} watchdog SIM(s).");

        return self::SUCCESS;
    }
}