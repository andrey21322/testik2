<?php

declare(strict_types=1);

namespace App\Services;

use App\Events\RateSignificantlyChanged;
use App\Models\CurrencyHistory;
use App\Models\ExchangeRate;
use App\Repositories\Contracts\ExchangeRateRepositoryInterface;
use App\Services\Contracts\ExchangeRateServiceInterface;
use App\Services\Integrations\MinfinService;
use App\Services\Integrations\NbuService;
use App\Support\Enums\Currency;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExchangeRateService implements ExchangeRateServiceInterface
{
    private const RATES_TTL   = 900;  // 15 minutes
    private const STATS_TTL   = 3600; // 1 hour

    public function __construct(
        private readonly ExchangeRateRepositoryInterface $rateRepository,
        private readonly MinfinService $minfinService,
        private readonly NbuService $nbuService,
    ) {}

    public function getRatesForCurrency(Currency $currency, bool $fresh = false): Collection
    {
        $cacheKey = "rates.currency.{$currency->value}";

        if ($fresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, self::RATES_TTL, function () use ($currency) {
            return $this->rateRepository->latestForCurrency($currency->value);
        });
    }

    public function getRatesForBank(int $bankId, bool $fresh = false): Collection
    {
        $cacheKey = "rates.bank.{$bankId}";

        if ($fresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, self::RATES_TTL, function () use ($bankId) {
            return $this->rateRepository->latestForBank($bankId);
        });
    }

    public function getAverageRates(Currency $currency): array
    {
        $cacheKey = "rates.average.{$currency->value}";

        return Cache::remember($cacheKey, self::RATES_TTL, function () use ($currency) {
            $result = $this->rateRepository->averageForCurrency($currency->value);

            return [
                'currency'   => $currency->value,
                'avg_buy'    => round((float) ($result->avg_buy ?? 0), 4),
                'avg_sell'   => round((float) ($result->avg_sell ?? 0), 4),
                'min_buy'    => round((float) ($result->min_buy ?? 0), 4),
                'max_buy'    => round((float) ($result->max_buy ?? 0), 4),
                'min_sell'   => round((float) ($result->min_sell ?? 0), 4),
                'max_sell'   => round((float) ($result->max_sell ?? 0), 4),
                'bank_count' => (int) ($result->bank_count ?? 0),
            ];
        });
    }

    public function getNbuRates(): array
    {
        return Cache::remember('rates.nbu', self::RATES_TTL, function () {
            try {
                return $this->nbuService->getRates();
            } catch (\Throwable $e) {
                Log::warning('NBU API unavailable', ['error' => $e->getMessage()]);
                return [];
            }
        });
    }

    public function refreshAllRates(): void
    {
        $now  = now();
        $rows = [];

        foreach (Currency::cases() as $currency) {
            try {
                $minfinRates = $this->minfinService->getRatesForCurrency($currency);

                foreach ($minfinRates as $rate) {
                    $rows[] = [
                        'bank_id'       => $rate['bank_id'],
                        'currency_code' => $currency->value,
                        'buy_rate'      => $rate['buy'],
                        'sell_rate'     => $rate['sell'],
                        'fetched_at'    => $now,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ];
                }

                Cache::forget("rates.currency.{$currency->value}");
                Cache::forget("rates.average.{$currency->value}");
            } catch (\Throwable $e) {
                Log::error("Failed to refresh rates for {$currency->value}", [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (!empty($rows)) {
            DB::transaction(function () use ($rows) {
                $this->rateRepository->upsert($rows);
            });

            $this->dispatchChangeNotificationsIfNeeded($rows);
        }

        Cache::forget('rates.nbu');
    }

    public function getStatistics(Currency $currency, string $from, string $to): array
    {
        $cacheKey = "stats.{$currency->value}.{$from}.{$to}";

        return Cache::remember($cacheKey, self::STATS_TTL, function () use ($currency, $from, $to) {
            $history = CurrencyHistory::forCurrency($currency->value)
                ->dateRange($from, $to)
                ->whereNull('bank_id')
                ->orderBy('snapshot_date')
                ->get();

            if ($history->isEmpty()) {
                return [
                    'currency' => $currency->value,
                    'from'     => $from,
                    'to'       => $to,
                    'data'     => [],
                    'summary'  => null,
                ];
            }

            $data    = $history->map(fn ($h) => [
                'date'          => $h->snapshot_date->toDateString(),
                'avg_buy'       => (float) $h->avg_buy_rate,
                'avg_sell'      => (float) $h->avg_sell_rate,
                'nbu_rate'      => (float) $h->nbu_rate,
                'min_buy'       => (float) $h->min_buy_rate,
                'max_buy'       => (float) $h->max_buy_rate,
                'volatility'    => $h->max_buy_rate && $h->min_buy_rate
                    ? round(((float)$h->max_buy_rate - (float)$h->min_buy_rate) / (float)$h->avg_buy_rate * 100, 2)
                    : 0,
            ])->values();

            $first = $data->first();
            $last  = $data->last();

            $buyChange  = $first['avg_buy']  > 0 ? round(($last['avg_buy']  - $first['avg_buy'])  / $first['avg_buy']  * 100, 2) : 0;
            $sellChange = $first['avg_sell'] > 0 ? round(($last['avg_sell'] - $first['avg_sell']) / $first['avg_sell'] * 100, 2) : 0;

            return [
                'currency' => $currency->value,
                'from'     => $from,
                'to'       => $to,
                'data'     => $data,
                'summary'  => [
                    'buy_change_pct'  => $buyChange,
                    'sell_change_pct' => $sellChange,
                    'avg_buy'         => $data->avg('avg_buy'),
                    'avg_sell'        => $data->avg('avg_sell'),
                    'avg_volatility'  => $data->avg('volatility'),
                ],
            ];
        });
    }

    private function dispatchChangeNotificationsIfNeeded(array $newRates): void
    {
        $threshold = (float) config('exchange.rate_change_threshold', 5.0);

        foreach ($newRates as $rate) {
            $previous = ExchangeRate::query()
                ->where('bank_id', $rate['bank_id'])
                ->where('currency_code', $rate['currency_code'])
                ->where('fetched_at', '<', $rate['fetched_at'])
                ->latest('fetched_at')
                ->first();

            if (!$previous || $previous->sell_rate <= 0) {
                continue;
            }

            $changePct = abs(($rate['sell_rate'] - $previous->sell_rate) / $previous->sell_rate * 100);

            if ($changePct >= $threshold) {
                event(new RateSignificantlyChanged(
                    bankId:       $rate['bank_id'],
                    currencyCode: $rate['currency_code'],
                    oldRate:      (float) $previous->sell_rate,
                    newRate:      (float) $rate['sell_rate'],
                    changePct:    round($changePct, 2),
                ));
            }
        }
    }
}
