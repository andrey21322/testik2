<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Bank;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Enums\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'user_id'             => User::factory(),
            'bank_id'             => Bank::factory(),
            'currency_code'       => $this->faker->randomElement(Currency::cases())->value,
            'email_notifications' => true,
            'threshold'           => 5.0,
        ];
    }
}
