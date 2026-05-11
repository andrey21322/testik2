<?php

declare(strict_types=1);

use App\Jobs\RefreshBranches;
use App\Jobs\RefreshExchangeRates;
use App\Jobs\TakeRateSnapshot;
use Illuminate\Support\Facades\Schedule;

Schedule::job(RefreshExchangeRates::class)->everyFifteenMinutes()->withoutOverlapping();
Schedule::job(TakeRateSnapshot::class)->dailyAt('23:55')->withoutOverlapping();
Schedule::job(RefreshBranches::class)->weekly()->withoutOverlapping();
