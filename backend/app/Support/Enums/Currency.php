<?php

declare(strict_types=1);

namespace App\Support\Enums;

enum Currency: string
{
    case USD = 'USD';
    case EUR = 'EUR';
    case GBP = 'GBP';
    case CHF = 'CHF';
    case PLN = 'PLN';

    public function label(): string
    {
        return match($this) {
            self::USD => 'US Dollar',
            self::EUR => 'Euro',
            self::GBP => 'British Pound',
            self::CHF => 'Swiss Franc',
            self::PLN => 'Polish Zloty',
        };
    }

    public function symbol(): string
    {
        return match($this) {
            self::USD => '$',
            self::EUR => '€',
            self::GBP => '£',
            self::CHF => 'Fr',
            self::PLN => 'zł',
        };
    }

    public function mfinCode(): string
    {
        return match($this) {
            self::USD => 'usd',
            self::EUR => 'eur',
            self::GBP => 'gbp',
            self::CHF => 'chf',
            self::PLN => 'pln',
        };
    }

    public static function codes(): array
    {
        return array_column(self::cases(), 'value');
    }
}
