<?php

declare(strict_types=1);

namespace App\Data\Currency;

use App\Support\Enums\Currency;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class ExchangeRateData extends Data
{
    public function __construct(
        public readonly int $bank_id,
        public readonly Currency $currency_code,
        public readonly float $buy_rate,
        public readonly float $sell_rate,
        public readonly CarbonImmutable $fetched_at,
    ) {}
}
