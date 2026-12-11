<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class NetworkProbeService
{
    /**
     * Silently check if a Nigerian MSISDN is currently active on a mobile network.
     *
     * @return array{state: 'REACHABLE'|'ABSENT'|'UNKNOWN', raw_status: string}
     */
    public function checkReachability(string $e164Phone): array
    {
        $driver = config('services.watchdog.driver', 'mock');

        if ($driver === 'infobip') {
            return $this->probeViaInfobipHlr($e164Phone);
        }

        return $this->probeViaMock($e164Phone);
    }

    private function probeViaInfobipHlr(string $e164Phone): array
    {
        $baseUrl = rtrim((string) config('services.infobip.base_url'), '/');

        if ($baseUrl === '' || blank(config('services.infobip.api_key'))) {
            return [
                'state' => 'UNKNOWN',
                'raw_status' => 'INFOBIP_NOT_CONFIGURED',
            ];
        }

        $msisdn = ltrim($e164Phone, '+');

        $response = Http::withHeaders([
            'Authorization' => 'App ' . config('services.infobip.api_key'),
            'Accept' => 'application/json',
        ])
            ->baseUrl($baseUrl)
            ->timeout(15)
            ->post('/number/1/query', [
                'to' => [$msisdn],
            ]);

        if (!$response->successful()) {
            return [
                'state' => 'UNKNOWN',
                'raw_status' => 'HTTP_' . $response->status(),
            ];
        }

        $result = $response->json('results.0', []);
        $statusGroup = strtoupper((string) ($result['status']['groupName'] ?? ''));
        $statusName = strtoupper((string) ($result['status']['name'] ?? 'UNKNOWN'));

        if ($statusGroup === 'DELIVERED' || $statusName === 'DELIVERED_TO_HANDSET') {
            return [
                'state' => 'REACHABLE',
                'raw_status' => $statusName,
            ];
        }

        if (in_array($statusName, ['ABSENT_SUBSCRIBER', 'UNKNOWN_SUBSCRIBER', 'UNIDENTIFIED_SUBSCRIBER', 'CALL_BARRED'], true)) {
            return [
                'state' => 'ABSENT',
                'raw_status' => $statusName,
            ];
        }

        return [
            'state' => 'UNKNOWN',
            'raw_status' => $statusName,
        ];
    }

    private function probeViaMock(string $e164Phone): array
    {
        $simulatedState = Cache::get("watchdog_mock_state:{$e164Phone}", 'ABSENT');

        return [
            'state' => $simulatedState === 'REACHABLE' ? 'REACHABLE' : 'ABSENT',
            'raw_status' => "MOCK_{$simulatedState}",
        ];
    }
}