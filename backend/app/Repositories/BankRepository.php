<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Bank;
use App\Repositories\Contracts\BankRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BankRepository implements BankRepositoryInterface
{
    public function all(): Collection
    {
        return Bank::active()
            ->orderBy('rating', 'desc')
            ->get();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Bank::active();

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'ilike', "%{$filters['search']}%")
                  ->orWhere('description', 'ilike', "%{$filters['search']}%");
            });
        }

        if (isset($filters['min_rating'])) {
            $query->where('rating', '>=', $filters['min_rating']);
        }

        $sort  = $filters['sort'] ?? 'rating';
        $order = $filters['order'] ?? 'desc';

        if (in_array($sort, ['name', 'rating', 'created_at'], true)) {
            $query->orderBy($sort, $order === 'asc' ? 'asc' : 'desc');
        }

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Bank
    {
        return Bank::find($id);
    }

    public function findBySlug(string $slug): ?Bank
    {
        return Bank::where('slug', $slug)->first();
    }

    public function withLatestRates(): Collection
    {
        return Bank::active()
            ->with(['exchangeRates' => function ($query) {
                $query->select(['bank_id', 'currency_code', 'buy_rate', 'sell_rate', 'fetched_at'])
                      ->orderByDesc('fetched_at');
            }])
            ->orderBy('rating', 'desc')
            ->get();
    }
}
