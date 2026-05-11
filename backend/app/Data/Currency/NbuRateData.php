<?php

declare(strict_types=1);

namespace App\Data\Currency;

use Spatie\LaravelData\Data;

class NbuRateData extends Data
{
    public function __construct(
        public readonly string $currency_code,
        public readonly float $rate,
        public readonly string $date,
    ) {}
}
