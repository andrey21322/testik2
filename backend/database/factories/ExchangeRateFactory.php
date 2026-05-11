<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Bank;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Support\Enums\Currency as CurrencyEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExchangeRateFactory extends Factory
{
    protected $model = ExchangeRate::class;

    public function definition(): array
    {
        $buy = $this->faker->randomFloat(4, 35, 55);

        return [
            'bank_id'       => Bank::factory(),
            'currency_code' => $this->faker->randomElement(CurrencyEnum::cases())->value,
            'buy_rate'      => $buy,
            'sell_rate'     => round($buy + $this->faker->randomFloat(2, 0.3, 1.5), 4),
            'fetched_at'    => now(),
        ];
    }

    public function forCurrency(CurrencyEnum $currency): static
    {
        return $this->state(['currency_code' => $currency->value]);
    }
}
