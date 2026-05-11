<?php

declare(strict_types=1);

namespace App\Data\Branch;

use Spatie\LaravelData\Data;

class BranchData extends Data
{
    public function __construct(
        public readonly int $bank_id,
        public readonly string $name,
        public readonly string $address,
        public readonly ?string $city,
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly ?string $phone,
        public readonly ?array $working_hours,
        public readonly bool $is_active = true,
    ) {}
}
