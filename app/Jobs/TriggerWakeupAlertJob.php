<?php

namespace App\Jobs;

use App\Models\MonitoredSim;
use App\Services\EmergencyAlertService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class TriggerWakeupAlertJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 2;
    public int $uniqueFor = 3600;

    public function __construct(
        public readonly int $simId,
    ) {}

    public function uniqueId(): string
    {
        return "wakeup_alert_sim_{$this->simId}";
    }

    public function handle(EmergencyAlertService $alerts): void
    {
        $shouldAlert = DB::transaction(function (): bool {
            $sim = MonitoredSim::where('id', $this->simId)
                ->lockForUpdate()
                ->first();

            if (! $sim || $sim->status === 'compromised_woken_up') {
                return false;
            }

            $sim->update([
                'status' => 'compromised_woken_up',
                'last_probe_at' => now(),
                'last_network_state' => 'REACHABLE',
            ]);

            return true;
        });

        if (! $shouldAlert) {
            return;
        }

        $sim = MonitoredSim::with(['user', 'bankLinks'])->findOrFail($this->simId);
        $alerts->dispatchWakeupAlerts($sim);
    }
}