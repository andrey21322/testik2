<?php

declare(strict_types=1);

use App\Jobs\RefreshExchangeRates;
use App\Models\Bank;
use App\Models\ExchangeRate;
use App\Services\ExchangeRateService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

describe('RefreshExchangeRates Job', function () {
    it('dispatches to queue', function () {
        Queue::fake();

        RefreshExchangeRates::dispatch();

        Queue::assertPushed(RefreshExchangeRates::class);
    });

    it('has correct retry configuration', function () {
        $job = new RefreshExchangeRates();
        expect($job->tries)->toBe(3);
        expect($job->timeout)->toBe(120);
    });
});
