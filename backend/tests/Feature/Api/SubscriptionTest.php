<?php

declare(strict_types=1);

use App\Models\Bank;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Enums\Currency;

describe('Subscriptions API', function () {
    describe('GET /api/v1/subscriptions', function () {
        it('returns user subscriptions', function () {
            $user  = User::factory()->create();
            $bank  = Bank::factory()->create(['is_active' => true]);
            Subscription::factory()->create([
                'user_id'       => $user->id,
                'bank_id'       => $bank->id,
                'currency_code' => 'USD',
            ]);

            $this->actingAs($user)
                ->getJson('/api/v1/subscriptions')
                ->assertOk()
                ->assertJsonCount(1, 'data');
        });

        it('requires authentication', function () {
            $this->getJson('/api/v1/subscriptions')
                ->assertUnauthorized();
        });
    });

    describe('POST /api/v1/subscriptions', function () {
        it('creates a subscription', function () {
            $user = User::factory()->create();
            $bank = Bank::factory()->create(['is_active' => true]);

            $this->actingAs($user)
                ->postJson('/api/v1/subscriptions', [
                    'bank_id'             => $bank->id,
                    'currency_code'       => 'USD',
                    'email_notifications' => true,
                    'threshold'           => 5.0,
                ])
                ->assertCreated()
                ->assertJsonStructure(['data' => ['id', 'user_id', 'bank_id', 'currency_code']]);

            expect(Subscription::where('user_id', $user->id)->exists())->toBeTrue();
        });

        it('rejects subscription without bank or currency', function () {
            $user = User::factory()->create();

            $this->actingAs($user)
                ->postJson('/api/v1/subscriptions', [
                    'email_notifications' => true,
                ])
                ->assertUnprocessable();
        });

        it('rejects invalid currency', function () {
            $user = User::factory()->create();

            $this->actingAs($user)
                ->postJson('/api/v1/subscriptions', [
                    'currency_code' => 'INVALID',
                ])
                ->assertUnprocessable();
        });
    });

    describe('PUT /api/v1/subscriptions/{id}', function () {
        it('updates own subscription', function () {
            $user         = User::factory()->create();
            $subscription = Subscription::factory()->create(['user_id' => $user->id]);

            $this->actingAs($user)
                ->putJson("/api/v1/subscriptions/{$subscription->id}", [
                    'email_notifications' => false,
                    'threshold'           => 10.0,
                ])
                ->assertOk();

            expect($subscription->fresh()->email_notifications)->toBeFalse();
        });

        it('forbids updating another users subscription', function () {
            $owner        = User::factory()->create();
            $other        = User::factory()->create();
            $subscription = Subscription::factory()->create(['user_id' => $owner->id]);

            $this->actingAs($other)
                ->putJson("/api/v1/subscriptions/{$subscription->id}", [
                    'email_notifications' => false,
                ])
                ->assertForbidden();
        });
    });

    describe('DELETE /api/v1/subscriptions/{id}', function () {
        it('deletes own subscription', function () {
            $user         = User::factory()->create();
            $subscription = Subscription::factory()->create(['user_id' => $user->id]);

            $this->actingAs($user)
                ->deleteJson("/api/v1/subscriptions/{$subscription->id}")
                ->assertNoContent();

            expect(Subscription::find($subscription->id))->toBeNull();
        });

        it('forbids deleting another users subscription', function () {
            $owner        = User::factory()->create();
            $other        = User::factory()->create();
            $subscription = Subscription::factory()->create(['user_id' => $owner->id]);

            $this->actingAs($other)
                ->deleteJson("/api/v1/subscriptions/{$subscription->id}")
                ->assertForbidden();
        });
    });
});
