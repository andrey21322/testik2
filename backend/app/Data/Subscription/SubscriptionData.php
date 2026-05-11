<?php

declare(strict_types=1);

namespace App\Data\Subscription;

use App\Support\Enums\Currency;
use Spatie\LaravelData\Attributes\Validation\Between;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;

class SubscriptionData extends Data
{
    public function __construct(
        public readonly int $user_id,
        #[Nullable]
        public readonly ?int $bank_id,
        #[Nullable]
        public readonly ?Currency $currency_code,
        public readonly bool $email_notifications = true,
        #[Between(0, 100)]
        public readonly float $threshold = 5.0,
    ) {}
}
