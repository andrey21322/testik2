<?php

declare(strict_types=1);

namespace App\Services\Integrations;

use App\Models\Bank;
use App\Support\Enums\Currency;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MinfinService
{
    private const BASE_URL   = 'https://minfin.com.ua/api/currency';
    private const TIMEOUT    = 15;
    private const RETRY_TIMES = 3;
    private const RETRY_SLEEP = 500; // ms

    private array $bankSlugMap = [
        'privatbank'    => 'privatbank',
        'monobank'      => 'monobank',
        'oschadbank'    => 'oschadbank',
        'pumb'          => 'pumb',
        'raiffeisen'    => 'raiffeisen',
    ];

    public function getRatesForCurrency(Currency $currency): array
    {
        try {
            $response = Http::timeout(self::TIMEOUT)
                ->retry(self::RETRY_TIMES, self::RETRY_SLEEP, fn ($e) => $e instanceof RequestException)
                ->get(self::BASE_URL . "/rates/banks/{$currency->mfinCode()}", [
                    'locale' => 'uk',
                ]);

            $response->throw();

            return $this->parseRatesResponse($response->json() ?? [], $currency);
        } catch (RequestException $e) {
            Log::error("Minfin API error for {$currency->value}", [
                'status' => $e->response?->status(),
                'error'  => $e->getMessage(),
            ]);
            return [];
        } catch (\Throwable $e) {
            Log::error("Minfin unexpected error for {$currency->value}", [
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    private function parseRatesResponse(array $data, Currency $currency): array
    {
        $rates = [];
        $banks = Bank::active()->pluck('id', 'slug')->toArray();

        foreach ($data as $item) {
            $slug   = $this->normalizeSlug((string) ($item['org']['slug'] ?? $item['org']['name'] ?? ''));
            $bankId = $banks[$slug] ?? null;

            if ($bankId === null) {
                continue;
            }

            $buy  = $this->parseRate($item['buy'] ?? null);
            $sell = $this->parseRate($item['sale'] ?? $item['sell'] ?? null);

            if ($buy === null || $sell === null || $buy <= 0 || $sell <= 0) {
                continue;
            }

            $rates[] = [
                'bank_id' => $bankId,
                'buy'     => $buy,
                'sell'    => $sell,
            ];
        }

        return $rates;
    }

    private function parseRate(mixed $value): ?float
    {
        if ($value === null || $value === '' || $value === '-') {
            return null;
        }

        $float = filter_var(str_replace(',', '.', (string) $value), FILTER_VALIDATE_FLOAT);

        return $float !== false ? $float : null;
    }

    private function normalizeSlug(string $slug): string
    {
        return strtolower(preg_replace('/[^a-z0-9\-]/', '', $slug) ?? $slug);
    }
}
