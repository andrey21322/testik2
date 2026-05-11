<?php

declare(strict_types=1);

use App\Models\Bank;
use App\Models\Branch;
use App\Services\BranchService;

describe('BranchService', function () {
    it('returns branches for a bank', function () {
        $bank = Bank::factory()->create(['is_active' => true]);
        Branch::factory()->count(3)->create(['bank_id' => $bank->id, 'is_active' => true]);

        $service  = app(BranchService::class);
        $branches = $service->getBranchesForBank($bank->id);

        expect($branches)->toHaveCount(3);
    });

    it('returns empty collection for invalid coordinates', function () {
        $service  = app(BranchService::class);
        $branches = $service->getNearby(999.0, 999.0);

        expect($branches)->toBeEmpty();
    });

    it('returns empty collection for invalid lat > 90', function () {
        $service  = app(BranchService::class);
        $branches = $service->getNearby(91.0, 30.0);

        expect($branches)->toBeEmpty();
    });

    it('finds nearby branches', function () {
        $bank = Bank::factory()->create(['is_active' => true]);

        // Kyiv center
        Branch::factory()->create([
            'bank_id'   => $bank->id,
            'latitude'  => 50.4501,
            'longitude' => 30.5234,
            'is_active' => true,
        ]);

        // Far away (Lviv ~470km)
        Branch::factory()->create([
            'bank_id'   => $bank->id,
            'latitude'  => 49.8397,
            'longitude' => 24.0297,
            'is_active' => true,
        ]);

        $service  = app(BranchService::class);
        $branches = $service->getNearby(50.4501, 30.5234, 10.0);

        expect($branches)->toHaveCount(1);
    });
});
