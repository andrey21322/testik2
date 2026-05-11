<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Bank;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        return [
            'bank_id'       => Bank::factory(),
            'name'          => $this->faker->company() . ' Branch',
            'address'       => $this->faker->streetAddress(),
            'city'          => $this->faker->city(),
            'latitude'      => $this->faker->latitude(44, 52),
            'longitude'     => $this->faker->longitude(22, 40),
            'phone'         => $this->faker->phoneNumber(),
            'working_hours' => [
                ['day' => 'Mon-Fri', 'open' => '09:00', 'close' => '18:00'],
            ],
            'is_active'     => true,
        ];
    }
}
