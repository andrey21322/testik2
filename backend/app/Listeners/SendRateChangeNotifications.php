<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\RateSignificantlyChanged;
use App\Jobs\SendRateChangeEmail;
use App\Models\Subscription;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendRateChangeNotifications implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(RateSignificantlyChanged $event): void
    {
        $subscriptions = Subscription::withNotifications()
            ->where(function ($q) use ($event) {
                $q->where('currency_code', $event->currencyCode)
                  ->orWhere('bank_id', $event->bankId);
            })
            ->with('user')
            ->get();

        foreach ($subscriptions as $subscription) {
            if ($event->changePct < $subscription->threshold) {
                continue;
            }

            if (!$subscription->user->notifications_enabled) {
                continue;
            }

            SendRateChangeEmail::dispatch(
                $subscription->user,
                $event->bankId,
                $event->currencyCode,
                $event->oldRate,
                $event->newRate,
                $event->changePct,
            )->onQueue('notifications');
        }
    }
}
