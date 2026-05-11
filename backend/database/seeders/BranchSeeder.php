<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    private array $kyivBranches = [
        ['name' => 'Центральне відділення', 'address' => 'вул. Хрещатик, 22', 'city' => 'Київ', 'lat' => 50.4501, 'lng' => 30.5234],
        ['name' => 'Відділення Поділ',      'address' => 'вул. Сагайдачного, 16', 'city' => 'Київ', 'lat' => 50.4617, 'lng' => 30.5189],
        ['name' => 'Відділення Позняки',    'address' => 'вул. Ревуцького, 9',     'city' => 'Київ', 'lat' => 50.3983, 'lng' => 30.6316],
        ['name' => 'Відділення Оболонь',    'address' => 'пр. Оболонський, 31',    'city' => 'Київ', 'lat' => 50.5085, 'lng' => 30.4975],
        ['name' => 'Відділення Троєщина',   'address' => 'вул. Бальзака, 4',       'city' => 'Київ', 'lat' => 50.5240, 'lng' => 30.6060],
    ];

    public function run(): void
    {
        $banks = Bank::active()->get();

        foreach ($banks as $bank) {
            foreach ($this->kyivBranches as $i => $branchData) {
                Branch::updateOrCreate(
                    ['bank_id' => $bank->id, 'address' => $branchData['address']],
                    [
                        'name'          => "{$bank->name} — {$branchData['name']}",
                        'city'          => $branchData['city'],
                        'latitude'      => $branchData['lat'] + ($i * 0.001),
                        'longitude'     => $branchData['lng'] + ($bank->id * 0.001),
                        'phone'         => $bank->phone,
                        'working_hours' => [
                            ['day' => 'Mon-Fri', 'open' => '09:00', 'close' => '18:00'],
                            ['day' => 'Sat',     'open' => '10:00', 'close' => '15:00'],
                        ],
                        'is_active'     => true,
                    ]
                );
            }
        }
    }
}
