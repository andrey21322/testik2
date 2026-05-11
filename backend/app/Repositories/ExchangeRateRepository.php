<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ExchangeRate;
use App\Repositories\Contracts\ExchangeRateRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ExchangeRateRepository implements ExchangeRateRepositoryInterface
{
    public function latestForCurrency(string $currencyCode): Collection
    {
        return ExchangeRate::query()
            ->with('bank')
            ->forCurrency($currencyCode)
            ->whereIn('id', function ($sub) use ($currencyCode) {
                $sub->selectRaw('MAX(id)')
                    ->from('exchange_rates')
                    ->where('currency_code', $currencyCode)
                    ->groupBy('bank_id');
            })
            ->orderByDesc('fetched_at')
            ->get();
    }

    public function latestForBank(int $bankId): Collection
    {
        return ExchangeRate::query()
            ->where('bank_id', $bankId)
            ->whereIn('id', function ($sub) use ($bankId) {
                $sub->selectRaw('MAX(id)')
                    ->from('exchange_rates')
                    ->where('bank_id', $bankId)
                    ->groupBy('currency_code');
            })
            ->orderBy('currency_code')
            ->get();
    }

    public function latestForBankAndCurrency(int $bankId, string $currencyCode): ?ExchangeRate
    {
        return ExchangeRate::query()
            ->where('bank_id', $bankId)
            ->forCurrency($currencyCode)
            ->latest('fetched_at')
            ->first();
    }

    public function averageForCurrency(string $currencyCode): mixed
    {
        $subQuery = ExchangeRate::query()
            ->selectRaw('DISTINCT ON (bank_id) bank_id, buy_rate, sell_rate, fetched_at')
            ->forCurrency($currencyCode)
            ->orderByRaw('bank_id, fetched_at DESC');

        return DB::query()
            ->fromSub($subQuery, 'latest_rates')
            ->selectRaw('
                AVG(buy_rate)  AS avg_buy,
                AVG(sell_rate) AS avg_sell,
                MIN(buy_rate)  AS min_buy,
                MAX(buy_rate)  AS max_buy,
                MIN(sell_rate) AS min_sell,
                MAX(sell_rate) AS max_sell,
                COUNT(*)       AS bank_count
            ')
            ->first();
    }

    public function upsert(array $data): void
    {
        ExchangeRate::upsert(
            $data,
            ['bank_id', 'currency_code', 'fetched_at'],
            ['buy_rate', 'sell_rate', 'updated_at']
        );
    }

    public function cleanStale(int $hoursOld = 48): int
    {
        return ExchangeRate::where('fetched_at', '<', now()->subHours($hoursOld))->delete();
    }
}
