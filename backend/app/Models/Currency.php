<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Enums\Currency as CurrencyEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'code'      => CurrencyEnum::class,
    ];

    public function exchangeRates(): HasMany
    {
        return $this->hasMany(ExchangeRate::class, 'currency_code', 'code');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'currency_code', 'code');
    }

    public function history(): HasMany
    {
        return $this->hasMany(CurrencyHistory::class, 'currency_code', 'code');
    }
}
