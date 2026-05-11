<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Enums\Currency as CurrencyEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExchangeRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_id',
        'currency_code',
        'buy_rate',
        'sell_rate',
        'fetched_at',
    ];

    protected $casts = [
        'buy_rate'      => 'decimal:4',
        'sell_rate'     => 'decimal:4',
        'fetched_at'    => 'datetime',
        'currency_code' => CurrencyEnum::class,
    ];

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_code', 'code');
    }

    public function scopeForCurrency(Builder $query, string $code): Builder
    {
        return $query->where('currency_code', $code);
    }

    public function scopeLatest(Builder $query): Builder
    {
        return $query->orderByDesc('fetched_at');
    }

    public function scopeFresh(Builder $query, int $minutes = 60): Builder
    {
        return $query->where('fetched_at', '>=', now()->subMinutes($minutes));
    }
}
