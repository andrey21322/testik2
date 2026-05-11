<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Bank;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BankRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    public function findById(int $id): ?Bank;

    public function findBySlug(string $slug): ?Bank;

    public function withLatestRates(): Collection;
}
