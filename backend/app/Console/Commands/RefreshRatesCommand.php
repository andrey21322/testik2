<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ExchangeRateService;
use Illuminate\Console\Command;

class RefreshRatesCommand extends Command
{
    protected $signature   = 'exchange:refresh-rates {--force : Bypass cache and force refresh}';
    protected $description = 'Refresh exchange rates from external APIs';

    public function handle(ExchangeRateService $service): int
    {
        $this->info('Refreshing exchange rates...');

        try {
            $service->refreshAllRates();
            $this->info('Exchange rates refreshed successfully.');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Failed: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
