<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    public function run(): void
    {
        $banks = [
            [
                'name'          => 'PrivatBank',
                'slug'          => 'privatbank',
                'description'   => 'Найбільший приватний банк України. Широка мережа відділень та банкоматів по всій країні.',
                'logo_url'      => 'https://privatbank.ua/img/logo.svg',
                'website'       => 'https://privatbank.ua',
                'rating'        => 4.2,
                'email'         => 'info@privatbank.ua',
                'phone'         => '3700',
                'legal_address' => 'м. Дніпро, вул. Набережна Перемоги, 50',
                'is_active'     => true,
            ],
            [
                'name'          => 'Monobank',
                'slug'          => 'monobank',
                'description'   => 'Перший мобільний банк України. Зручний додаток, кешбек та вигідні курси валют.',
                'logo_url'      => 'https://monobank.ua/img/logo.svg',
                'website'       => 'https://monobank.ua',
                'rating'        => 4.7,
                'email'         => 'support@monobank.ua',
                'phone'         => '0 800 500 470',
                'legal_address' => 'м. Київ, вул. Академіка Янгеля, 1',
                'is_active'     => true,
            ],
            [
                'name'          => 'Ощадбанк',
                'slug'          => 'oschadbank',
                'description'   => 'Державний ощадний банк України з найбільшою мережею відділень у країні.',
                'logo_url'      => 'https://www.oschadbank.ua/img/logo.svg',
                'website'       => 'https://www.oschadbank.ua',
                'rating'        => 3.8,
                'email'         => 'info@oschadbank.ua',
                'phone'         => '0 800 210 800',
                'legal_address' => 'м. Київ, вул. Госпітальна, 12Г',
                'is_active'     => true,
            ],
            [
                'name'          => 'ПУМБ',
                'slug'          => 'pumb',
                'description'   => 'Перший Український Міжнародний Банк — один з провідних банків України.',
                'logo_url'      => 'https://www.pumb.ua/img/logo.svg',
                'website'       => 'https://www.pumb.ua',
                'rating'        => 4.0,
                'email'         => 'info@pumb.ua',
                'phone'         => '0 800 500 782',
                'legal_address' => 'м. Донецьк, пр. Ілліча, 75 (юридична адреса)',
                'is_active'     => true,
            ],
            [
                'name'          => 'Райффайзен Банк',
                'slug'          => 'raiffeisen',
                'description'   => 'Австрійський банк з розвиненою мережею в Україні. Надійний партнер для бізнесу та приватних осіб.',
                'logo_url'      => 'https://www.raiffeisen.ua/img/logo.svg',
                'website'       => 'https://www.raiffeisen.ua',
                'rating'        => 4.4,
                'email'         => 'info@raiffeisen.ua',
                'phone'         => '0 800 505 770',
                'legal_address' => 'м. Київ, вул. Лескова, 9',
                'is_active'     => true,
            ],
        ];

        foreach ($banks as $bankData) {
            Bank::updateOrCreate(['slug' => $bankData['slug']], $bankData);
        }
    }
}
