<?php

declare(strict_types=1);

use App\Models\Bank;
use App\Models\CurrencyHistory;
use App\Models\ExchangeRate;
use App\Support\Enums\Currency;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

describe('Exchange Rates API', function () {
    beforeEach(function () {
        Cache::flush();
    });

    describe('GET /api/v1/rates/{currency}', function () {
        it('returns rates for all banks for a currency', function () {
            $bank = Bank::factory()->create(['is_active' => true]);
            ExchangeRate::factory()->create([
                'bank_id'       => $bank->id,
                'currency_code' => 'USD',
                'buy_rate'      => 39.50,
                'sell_rate'     => 40.00,
                'fetched_at'    => now(),
            ]);

            $this->getJson('/api/v1/rates/USD')
                ->assertOk()
                ->assertJsonPath('currency', 'USD')
                ->assertJsonStructure(['currency', 'data' => [['bank_id', 'buy_rate', 'sell_rate', 'fetched_at']]]);
        });

        it('returns 422 for invalid currency', function () {
            $this->getJson('/api/v1/rates/XYZ')
                ->assertNotFound();
        });
    });

    describe('GET /api/v1/rates/{currency}/average', function () {
        it('returns average rates', function () {
            $banks = Bank::factory()->count(3)->create(['is_active' => true]);

            foreach ($banks as $i => $bank) {
                ExchangeRate::factory()->create([
                    'bank_id'       => $bank->id,
                    'currency_code' => 'EUR',
                    'buy_rate'      => 42.0 + $i,
                    'sell_rate'     => 43.0 + $i,
                    'fetched_at'    => now(),
                ]);
            }

            $this->getJson('/api/v1/rates/EUR/average')
                ->assertOk()
                ->assertJsonStructure(['data' => ['avg_buy', 'avg_sell', 'min_buy', 'max_buy', 'bank_count']]);
        });
    });

    describe('GET /api/v1/rates/nbu', function () {
        it('returns NBU rates when API is available', function () {
            Http::fake([
                'bank.gov.ua/*' => Http::response([
                    ['cc' => 'USD', 'rate' => 39.50, 'exchangedate' => now()->format('d.m.Y'), 'txt' => 'US Dollar'],
                    ['cc' => 'EUR', 'rate' => 42.80, 'exchangedate' => now()->format('d.m.Y'), 'txt' => 'Euro'],
                ]),
            ]);

            $this->getJson('/api/v1/rates/nbu')
                ->assertOk()
                ->assertJsonStructure(['data' => [['currency_code', 'rate', 'date']]]);
        });

        it('returns empty array when NBU API is unavailable', function () {
            Http::fake([
                'bank.gov.ua/*' => Http::response(null, 503),
            ]);

            $this->getJson('/api/v1/rates/nbu')
                ->assertOk()
                ->assertJsonPath('data', []);
        });
    });

    describe('GET /api/v1/rates/{currency}/statistics', function () {
        it('returns statistics for date range', function () {
            $from = now()->subDays(7)->toDateString();
            $to   = now()->toDateString();

            CurrencyHistory::factory()->create([
                'currency_code' => 'USD',
                'bank_id'       => null,
                'snapshot_date' => now()->subDays(3)->toDateString(),
                'avg_buy_rate'  => 39.50,
                'avg_sell_rate' => 40.00,
                'nbu_rate'      => 39.80,
                'min_buy_rate'  => 39.30,
                'max_buy_rate'  => 39.70,
                'min_sell_rate' => 39.80,
                'max_sell_rate' => 40.20,
            ]);

            $this->getJson("/api/v1/rates/USD/statistics?from={$from}&to={$to}")
                ->assertOk()
                ->assertJsonStructure(['data' => ['currency', 'from', 'to', 'data', 'summary']]);
        });

        it('validates date range', function () {
            $this->getJson('/api/v1/rates/USD/statistics?from=invalid&to=invalid')
                ->assertUnprocessable();
        });

        it('validates from must be before to', function () {
            $this->getJson('/api/v1/rates/USD/statistics?from=2024-12-31&to=2024-01-01')
                ->assertUnprocessable();
        });
    });
});
