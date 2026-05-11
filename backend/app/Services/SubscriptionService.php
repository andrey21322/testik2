<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\Subscription\SubscriptionData;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function getForUser(User $user): Collection
    {
        return $user->subscriptions()
            ->with(['bank'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(User $user, SubscriptionData $data): Subscription
    {
        return DB::transaction(function () use ($user, $data) {
            return $user->subscriptions()->create([
                'bank_id'             => $data->bank_id,
                'currency_code'       => $data->currency_code?->value,
                'email_notifications' => $data->email_notifications,
                'threshold'           => $data->threshold,
            ]);
        });
    }

    public function update(Subscription $subscription, array $attributes): Subscription
    {
        $allowed = ['email_notifications', 'threshold'];

        $subscription->update(array_intersect_key($attributes, array_flip($allowed)));

        return $subscription->fresh();
    }

    public function delete(Subscription $subscription): void
    {
        $subscription->delete();
    }

    public function getUsersSubscribedToCurrency(string $currencyCode): Collection
    {
        return Subscription::withNotifications()
            ->where('currency_code', $currencyCode)
            ->with('user')
            ->get();
    }

    public function getUsersSubscribedToBank(int $bankId): Collection
    {
        return Subscription::withNotifications()
            ->where('bank_id', $bankId)
            ->with('user')
            ->get();
    }
}
