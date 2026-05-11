<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Bank;
use App\Repositories\Contracts\BankRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class BankService
{
    private const BANKS_TTL = 3600;

    public function __construct(
        private readonly BankRepositoryInterface $bankRepository,
    ) {}

    public function list(array $filters = []): Collection
    {
        if (empty($filters)) {
            return Cache::remember('banks.all', self::BANKS_TTL, fn () => $this->bankRepository->all());
        }

        return $this->bankRepository->all();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->bankRepository->paginate($perPage, $filters);
    }

    public function findBySlug(string $slug): ?Bank
    {
        return Cache::remember("banks.slug.{$slug}", self::BANKS_TTL, function () use ($slug) {
            return $this->bankRepository->findBySlug($slug);
        });
    }

    public function withLatestRates(): Collection
    {
        return Cache::remember('banks.with_rates', self::BANKS_TTL / 4, function () {
            return $this->bankRepository->withLatestRates();
        });
    }

    public function invalidateCache(?string $slug = null): void
    {
        Cache::forget('banks.all');
        Cache::forget('banks.with_rates');

        if ($slug) {
            Cache::forget("banks.slug.{$slug}");
        }
    }
}
