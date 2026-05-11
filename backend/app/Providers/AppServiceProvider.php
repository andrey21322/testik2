<?php

declare(strict_types=1);

namespace App\Providers;

use App\Events\RateSignificantlyChanged;
use App\Listeners\SendRateChangeNotifications;
use App\Models\Notification;
use App\Models\Subscription;
use App\Policies\NotificationPolicy;
use App\Policies\SubscriptionPolicy;
use App\Repositories\BankRepository;
use App\Repositories\Contracts\BankRepositoryInterface;
use App\Repositories\Contracts\ExchangeRateRepositoryInterface;
use App\Repositories\ExchangeRateRepository;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

class AppServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Subscription::class  => SubscriptionPolicy::class,
        Notification::class  => NotificationPolicy::class,
    ];

    public function register(): void
    {
        $this->app->bind(BankRepositoryInterface::class, BankRepository::class);
        $this->app->bind(ExchangeRateRepositoryInterface::class, ExchangeRateRepository::class);
    }

    public function boot(): void
    {
        $this->registerPolicies();

        Event::listen(
            RateSignificantlyChanged::class,
            SendRateChangeNotifications::class,
        );

        RateLimiter::for('api', function (Request $request) {
            $limit = (int) config('exchange.api_rate_limit', 600);

            return Limit::perMinute($limit)
                ->by($request->user()?->id ?: $request->ip());
        });
    }
}
