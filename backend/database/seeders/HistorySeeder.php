<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CurrencyHistory;
use App\Support\Enums\Currency;
use Illuminate\Database\Seeder;

class HistorySeeder extends Seeder
{
    private array $baseRates = [
        'USD' => ['buy' => 39.00, 'sell' => 40.00, 'nbu' => 39.50],
        'EUR' => ['buy' => 42.00, 'sell' => 43.50, 'nbu' => 42.80],
        'GBP' => ['buy' => 48.00, 'sell' => 50.00, 'nbu' => 49.20],
        'CHF' => ['buy' => 43.50, 'sell' => 45.00, 'nbu' => 44.20],
        'PLN' => ['buy' => 9.40,  'sell' => 9.90,  'nbu' => 9.65],
    ];

    public function run(): void
    {
        $days = 90;

        foreach (Currency::cases() as $currency) {
            $base = $this->baseRates[$currency->value];

            for ($i = $days; $i >= 0; $i--) {
                $date   = now()->subDays($i)->toDateString();
                $trend  = $i * 0.002;
                $noise  = (sin($i * 0.3) * 0.15);

                CurrencyHistory::updateOrCreate(
                    [
                        'currency_code' => $currency->value,
                        'bank_id'       => null,
                        'snapshot_date' => $date,
                    ],
                    [
                        'avg_buy_rate'  => round($base['buy']  + $trend + $noise, 4),
                        'avg_sell_rate' => round($base['sell'] + $trend + $noise + 0.5, 4),
                        'nbu_rate'      => round($base['nbu']  + $trend + $noise * 0.5, 4),
                        'min_buy_rate'  => round($base['buy']  + $trend + $noise - 0.2, 4),
                        'max_buy_rate'  => round($base['buy']  + $trend + $noise + 0.2, 4),
                        'min_sell_rate' => round($base['sell'] + $trend + $noise + 0.3, 4),
                        'max_sell_rate' => round($base['sell'] + $trend + $noise + 0.7, 4),
                    ]
                );
            }
        }
    }
}
