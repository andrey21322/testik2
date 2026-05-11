<?php

declare(strict_types=1);

namespace App\Services\Integrations;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FinanceUaService
{
    private const BASE_URL    = 'https://finance.ua';
    private const TIMEOUT     = 20;
    private const RETRY_TIMES = 3;
    private const RETRY_SLEEP = 1000;

    public function getBranches(string $bankSlug): array
    {
        try {
            $response = Http::timeout(self::TIMEOUT)
                ->retry(self::RETRY_TIMES, self::RETRY_SLEEP)
                ->get(self::BASE_URL . '/api/organization/v1/branches', [
                    'slug'   => $bankSlug,
                    'locale' => 'uk',
                ])
                ->throw();

            return $this->parseBranchesResponse($response->json() ?? []);
        } catch (RequestException $e) {
            Log::warning("Finance.ua branches API error for {$bankSlug}", [
                'status' => $e->response?->status(),
                'error'  => $e->getMessage(),
            ]);
            return [];
        } catch (\Throwable $e) {
            Log::error("Finance.ua unexpected error for {$bankSlug}", ['error' => $e->getMessage()]);
            return [];
        }
    }

    private function parseBranchesResponse(array $data): array
    {
        $branches = [];

        foreach ($data as $item) {
            $lat = filter_var($item['lat'] ?? null, FILTER_VALIDATE_FLOAT);
            $lng = filter_var($item['lng'] ?? $item['lon'] ?? null, FILTER_VALIDATE_FLOAT);

            if ($lat === false || $lng === false) {
                continue;
            }

            $branches[] = [
                'name'          => $item['name'] ?? 'Branch',
                'address'       => $item['address'] ?? '',
                'city'          => $item['city'] ?? null,
                'latitude'      => $lat,
                'longitude'     => $lng,
                'phone'         => $item['phone'] ?? null,
                'working_hours' => $this->parseWorkingHours($item['workTime'] ?? null),
            ];
        }

        return $branches;
    }

    private function parseWorkingHours(mixed $rawHours): ?array
    {
        if (empty($rawHours) || !is_array($rawHours)) {
            return null;
        }

        return array_map(fn ($h) => [
            'day'   => $h['day'] ?? '',
            'open'  => $h['from'] ?? '',
            'close' => $h['to'] ?? '',
        ], $rawHours);
    }
}
