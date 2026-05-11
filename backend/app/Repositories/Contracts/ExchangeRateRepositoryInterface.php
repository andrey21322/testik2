<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\ExchangeRate;
use Illuminate\Database\Eloquent\Collection;

interface ExchangeRateRepositoryInterface
{
    public function latestForCurrency(string $currencyCode): Collection;

    public function latestForBank(int $bankId): Collection;

    public function latestForBankAndCurrency(int $bankId, string $currencyCode): ?ExchangeRate;

    public function averageForCurrency(string $currencyCode): mixed;

    public function upsert(array $data): void;

    public function cleanStale(int $hoursOld = 48): int;
}
