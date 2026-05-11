<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CurrencyHistory;
use App\Support\Enums\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

class CurrencyHistoryFactory extends Factory
{
    protected $model = CurrencyHistory::class;

    public function definition(): array
    {
        $buy = $this->faker->randomFloat(4, 35, 55);

        return [
            'currency_code' => $this->faker->randomElement(Currency::cases())->value,
            'bank_id'       => null,
            'avg_buy_rate'  => $buy,
            'avg_sell_rate' => $buy + 1.0,
            'nbu_rate'      => $buy + 0.3,
            'min_buy_rate'  => $buy - 0.2,
            'max_buy_rate'  => $buy + 0.2,
            'min_sell_rate' => $buy + 0.8,
            'max_sell_rate' => $buy + 1.2,
            'snapshot_date' => $this->faker->dateTimeBetween('-90 days', 'now')->format('Y-m-d'),
        ];
    }
}
