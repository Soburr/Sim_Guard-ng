<?php

namespace App\Jobs;

use App\Models\MonitoredSim;
use App\Services\NetworkProbeService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckSimStateJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(
        public readonly int $simId,
    ) {}

    public function handle(NetworkProbeService $probe): void
    {
        $sim = MonitoredSim::find($this->simId);

        if (! $sim || $sim->mode !== 'watchdog' || $sim->status === 'compromised_woken_up') {
            return;
        }

        $result = $probe->checkReachability($sim->phone_number);

        $sim->update([
            'last_probe_at' => now(),
            'last_network_state' => $result['raw_status'],
        ]);

        if ($result['state'] === 'REACHABLE') {
            TriggerWakeupAlertJob::dispatch($sim->id);
        }
    }
}