<?php

declare(strict_types=1);

use App\Models\Bank;
use App\Repositories\BankRepository;
use App\Services\BankService;
use Illuminate\Support\Facades\Cache;

describe('BankService', function () {
    beforeEach(function () {
        Cache::flush();
    });

    it('caches bank list on first call', function () {
        Bank::factory()->count(3)->create(['is_active' => true]);

        $service = app(BankService::class);

        $first  = $service->list();
        $second = $service->list();

        expect($first->count())->toBe(3)
            ->and($second->count())->toBe(3);
    });

    it('finds bank by slug', function () {
        $bank = Bank::factory()->create(['slug' => 'test-bank', 'is_active' => true]);

        $result = app(BankService::class)->findBySlug('test-bank');

        expect($result)->not->toBeNull()
            ->and($result->id)->toBe($bank->id);
    });

    it('returns null for unknown slug', function () {
        $result = app(BankService::class)->findBySlug('does-not-exist');

        expect($result)->toBeNull();
    });

    it('invalidates cache on request', function () {
        Bank::factory()->create(['slug' => 'cached-bank', 'is_active' => true]);

        $service = app(BankService::class);
        $service->findBySlug('cached-bank');

        expect(Cache::has('banks.slug.cached-bank'))->toBeTrue();

        $service->invalidateCache('cached-bank');

        expect(Cache::has('banks.slug.cached-bank'))->toBeFalse();
    });
});
