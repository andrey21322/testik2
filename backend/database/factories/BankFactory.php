<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Bank;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BankFactory extends Factory
{
    protected $model = Bank::class;

    public function definition(): array
    {
        $name = $this->faker->company();

        return [
            'name'          => $name,
            'slug'          => Str::slug($name) . '-' . $this->faker->unique()->randomNumber(4),
            'description'   => $this->faker->paragraph(),
            'logo_url'      => 'https://picsum.photos/200',
            'website'       => $this->faker->url(),
            'rating'        => $this->faker->randomFloat(1, 2.0, 5.0),
            'email'         => $this->faker->companyEmail(),
            'phone'         => $this->faker->phoneNumber(),
            'legal_address' => $this->faker->address(),
            'is_active'     => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
