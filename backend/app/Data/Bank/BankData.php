<?php

declare(strict_types=1);

namespace App\Data\Bank;

use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Url;
use Spatie\LaravelData\Data;

class BankData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        #[Nullable, StringType]
        public readonly ?string $description,
        #[Nullable, Url]
        public readonly ?string $logo_url,
        #[Nullable, Url]
        public readonly ?string $website,
        #[Nullable, Min(0), Max(5)]
        public readonly ?float $rating,
        #[Nullable]
        public readonly ?string $email,
        #[Nullable]
        public readonly ?string $phone,
        #[Nullable]
        public readonly ?string $legal_address,
        public readonly bool $is_active = true,
    ) {}
}
