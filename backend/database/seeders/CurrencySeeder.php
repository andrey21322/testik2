<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Currency;
use App\Support\Enums\Currency as CurrencyEnum;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        foreach (CurrencyEnum::cases() as $currency) {
            Currency::updateOrCreate(
                ['code' => $currency->value],
                [
                    'name'      => $currency->label(),
                    'symbol'    => $currency->symbol(),
                    'is_active' => true,
                ]
            );
        }
    }
}
