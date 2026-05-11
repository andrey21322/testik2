<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\CurrencyHistory;
use App\Models\ExchangeRate;
use App\Services\Integrations\NbuService;
use App\Support\Enums\Currency;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TakeRateSnapshot implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function handle(NbuService $nbuService): void
    {
        $today   = now()->toDateString();
        $nbuData = collect($nbuService->getRates())->keyBy('currency_code');

        DB::transaction(function () use ($today, $nbuData) {
            foreach (Currency::cases() as $currency) {
                $aggregates = ExchangeRate::query()
                    ->where('currency_code', $currency->value)
                    ->where('fetched_at', '>=', now()->startOfDay())
                    ->selectRaw('
                        AVG(buy_rate)  AS avg_buy,
                        AVG(sell_rate) AS avg_sell,
                        MIN(buy_rate)  AS min_buy,
                        MAX(buy_rate)  AS max_buy,
                        MIN(sell_rate) AS min_sell,
                        MAX(sell_rate) AS max_sell
                    ')
                    ->first();

                if (!$aggregates || !$aggregates->avg_buy) {
                    continue;
                }

                $nbuRate = $nbuData->get($currency->value)['rate'] ?? null;

                CurrencyHistory::updateOrCreate(
                    [
                        'currency_code' => $currency->value,
                        'bank_id'       => null,
                        'snapshot_date' => $today,
                    ],
                    [
                        'avg_buy_rate'  => $aggregates->avg_buy,
                        'avg_sell_rate' => $aggregates->avg_sell,
                        'nbu_rate'      => $nbuRate,
                        'min_buy_rate'  => $aggregates->min_buy,
                        'max_buy_rate'  => $aggregates->max_buy,
                        'min_sell_rate' => $aggregates->min_sell,
                        'max_sell_rate' => $aggregates->max_sell,
                    ]
                );
            }
        });

        Log::info('Daily rate snapshot taken', ['date' => $today]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('TakeRateSnapshot failed', ['error' => $exception->getMessage()]);
    }
}
