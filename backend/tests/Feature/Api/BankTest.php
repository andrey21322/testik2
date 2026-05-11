<?php

declare(strict_types=1);

use App\Models\Bank;
use App\Models\ExchangeRate;
use App\Support\Enums\Currency;
use Illuminate\Support\Facades\Cache;

describe('Banks API', function () {
    describe('GET /api/v1/banks', function () {
        it('returns paginated list of active banks', function () {
            Bank::factory()->count(5)->create(['is_active' => true]);
            Bank::factory()->count(2)->inactive()->create();

            $response = $this->getJson('/api/v1/banks');

            $response->assertOk()
                ->assertJsonStructure([
                    'data' => [['id', 'name', 'slug', 'rating']],
                    'meta' => ['current_page', 'last_page', 'per_page', 'total'],
                ]);

            expect($response->json('meta.total'))->toBe(5);
        });

        it('filters by search term', function () {
            Bank::factory()->create(['name' => 'PrivatBank Test', 'is_active' => true]);
            Bank::factory()->create(['name' => 'MonoTest', 'is_active' => true]);

            $this->getJson('/api/v1/banks?search=PrivatBank')
                ->assertOk()
                ->assertJsonPath('meta.total', 1);
        });

        it('filters by minimum rating', function () {
            Bank::factory()->create(['rating' => 4.5, 'is_active' => true]);
            Bank::factory()->create(['rating' => 3.0, 'is_active' => true]);

            $this->getJson('/api/v1/banks?min_rating=4.0')
                ->assertOk()
                ->assertJsonPath('meta.total', 1);
        });

        it('respects per_page cap of 100', function () {
            Bank::factory()->count(3)->create(['is_active' => true]);

            $this->getJson('/api/v1/banks?per_page=200')
                ->assertOk()
                ->assertJsonPath('meta.per_page', 100);
        });
    });

    describe('GET /api/v1/banks/{slug}', function () {
        it('returns bank details by slug', function () {
            $bank = Bank::factory()->create(['is_active' => true]);

            $this->getJson("/api/v1/banks/{$bank->slug}")
                ->assertOk()
                ->assertJsonPath('data.slug', $bank->slug)
                ->assertJsonStructure(['data' => ['id', 'name', 'slug', 'rates', 'branches']]);
        });

        it('returns 404 for unknown slug', function () {
            $this->getJson('/api/v1/banks/nonexistent-bank')
                ->assertNotFound()
                ->assertJson(['message' => 'Bank not found.']);
        });
    });

    describe('GET /api/v1/banks/{slug}/rates', function () {
        it('returns current rates for a bank', function () {
            $bank = Bank::factory()->create(['is_active' => true]);
            ExchangeRate::factory()->count(3)->create([
                'bank_id'    => $bank->id,
                'fetched_at' => now(),
            ]);

            $this->getJson("/api/v1/banks/{$bank->slug}/rates")
                ->assertOk()
                ->assertJsonStructure(['data' => [['currency_code', 'buy_rate', 'sell_rate']]]);
        });
    });
});
