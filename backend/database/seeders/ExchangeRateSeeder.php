<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\ExchangeRate;
use App\Support\Enums\Currency;
use Illuminate\Database\Seeder;

class ExchangeRateSeeder extends Seeder
{
    private array $baseRates = [
        'USD' => ['buy' => 39.00, 'sell' => 40.00],
        'EUR' => ['buy' => 42.00, 'sell' => 43.50],
        'GBP' => ['buy' => 48.00, 'sell' => 50.00],
        'CHF' => ['buy' => 43.50, 'sell' => 45.00],
        'PLN' => ['buy' => 9.40,  'sell' => 9.90],
    ];

    public function run(): void
    {
        $banks = Bank::active()->get();
        $now   = now();

        foreach ($banks as $bank) {
            foreach (Currency::cases() as $currency) {
                $base  = $this->baseRates[$currency->value];
                $jitter = (float) ($bank->id * 0.05);

                ExchangeRate::updateOrCreate(
                    [
                        'bank_id'       => $bank->id,
                        'currency_code' => $currency->value,
                        'fetched_at'    => $now,
                    ],
                    [
                        'buy_rate'  => round($base['buy'] + $jitter - 0.1, 4),
                        'sell_rate' => round($base['sell'] + $jitter, 4),
                    ]
                );
            }
        }
    }
}
