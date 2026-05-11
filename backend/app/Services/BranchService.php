<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BranchService
{
    private const BRANCHES_TTL  = 3600;
    private const NEARBY_RADIUS = 15.0; // km

    public function getBranchesForBank(int $bankId): Collection
    {
        return Cache::remember("branches.bank.{$bankId}", self::BRANCHES_TTL, function () use ($bankId) {
            return Branch::active()
                ->where('bank_id', $bankId)
                ->orderBy('city')
                ->orderBy('name')
                ->get();
        });
    }

    public function getNearby(float $lat, float $lng, float $radius = self::NEARBY_RADIUS, ?int $bankId = null): Collection
    {
        if (!$this->isValidCoordinates($lat, $lng)) {
            Log::warning('Invalid coordinates for nearby search', compact('lat', 'lng'));
            return new Collection();
        }

        $query = Branch::active()->nearby($lat, $lng, $radius);

        if ($bankId !== null) {
            $query->where('bank_id', $bankId);
        }

        return $query->with('bank')->limit(50)->get();
    }

    public function invalidateBankCache(int $bankId): void
    {
        Cache::forget("branches.bank.{$bankId}");
    }

    private function isValidCoordinates(float $lat, float $lng): bool
    {
        return $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180;
    }
}
