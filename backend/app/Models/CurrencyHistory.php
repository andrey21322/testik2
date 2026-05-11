<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Enums\Currency as CurrencyEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrencyHistory extends Model
{
    use HasFactory;

    protected $table = 'currency_history';

    protected $fillable = [
        'currency_code',
        'bank_id',
        'avg_buy_rate',
        'avg_sell_rate',
        'nbu_rate',
        'min_buy_rate',
        'max_buy_rate',
        'min_sell_rate',
        'max_sell_rate',
        'snapshot_date',
    ];

    protected $casts = [
        'avg_buy_rate'  => 'decimal:4',
        'avg_sell_rate' => 'decimal:4',
        'nbu_rate'      => 'decimal:4',
        'min_buy_rate'  => 'decimal:4',
        'max_buy_rate'  => 'decimal:4',
        'min_sell_rate' => 'decimal:4',
        'max_sell_rate' => 'decimal:4',
        'snapshot_date' => 'date',
        'currency_code' => CurrencyEnum::class,
    ];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_code', 'code');
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function scopeForCurrency(Builder $query, string $code): Builder
    {
        return $query->where('currency_code', $code);
    }

    public function scopeDateRange(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('snapshot_date', [$from, $to]);
    }
}
