<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CurrencySeeder::class,
            BankSeeder::class,
            ExchangeRateSeeder::class,
            BranchSeeder::class,
            HistorySeeder::class,
        ]);

        // Demo user
        User::updateOrCreate(
            ['email' => 'demo@exchange.local'],
            [
                'name'                  => 'Demo User',
                'password'              => Hash::make('password'),
                'notifications_enabled' => true,
            ]
        );
    }
}
