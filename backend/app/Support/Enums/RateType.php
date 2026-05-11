<?php

declare(strict_types=1);

namespace App\Support\Enums;

enum RateType: string
{
    case BUY  = 'buy';
    case SELL = 'sell';
    case NBU  = 'nbu';
}
