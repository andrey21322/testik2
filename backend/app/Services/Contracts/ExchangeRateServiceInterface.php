<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Support\Enums\Currency;
use Illuminate\Support\Collection;

interface ExchangeRateServiceInterface
{
    public function getRatesForCurrency(Currency $currency, bool $fresh = false): Collection;

    public function getRatesForBank(int $bankId, bool $fresh = false): Collection;

    public function getAverageRates(Currency $currency): array;

    public function getNbuRates(): array;

    public function refreshAllRates(): void;

    public function getStatistics(Currency $currency, string $from, string $to): array;
}
