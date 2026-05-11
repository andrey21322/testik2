<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\ExchangeRateService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RefreshExchangeRates implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;
    public int $backoff = 60;

    public function handle(ExchangeRateService $service): void
    {
        Log::info('Starting exchange rate refresh job');

        $service->refreshAllRates();

        Log::info('Exchange rate refresh completed');
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('RefreshExchangeRates job failed', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }

    public function retryUntil(): \DateTime
    {
        return now()->addHours(2);
    }
}
