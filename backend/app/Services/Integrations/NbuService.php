<?php

declare(strict_types=1);

namespace App\Services\Integrations;

use App\Support\Enums\Currency;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NbuService
{
    private const BASE_URL    = 'https://bank.gov.ua/NBUStatService/v1/statdirectory/exchange';
    private const TIMEOUT     = 15;
    private const RETRY_TIMES = 3;
    private const RETRY_SLEEP = 500;

    public function getRates(): array
    {
        try {
            $response = Http::timeout(self::TIMEOUT)
                ->retry(self::RETRY_TIMES, self::RETRY_SLEEP)
                ->get(self::BASE_URL, ['json' => ''])
                ->throw();

            $supportedCodes = Currency::codes();

            return collect($response->json() ?? [])
                ->filter(fn ($item) => in_array($item['cc'] ?? '', $supportedCodes, true))
                ->map(fn ($item) => [
                    'currency_code' => $item['cc'],
                    'rate'          => (float) $item['rate'],
                    'date'          => $item['exchangedate'],
                    'name'          => $item['txt'] ?? '',
                ])
                ->values()
                ->all();
        } catch (RequestException $e) {
            Log::error('NBU API error', [
                'status' => $e->response?->status(),
                'error'  => $e->getMessage(),
            ]);
            return [];
        } catch (\Throwable $e) {
            Log::error('NBU unexpected error', ['error' => $e->getMessage()]);
            return [];
        }
    }
}
