<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Enums\Currency as CurrencyEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bank_id',
        'currency_code',
        'email_notifications',
        'threshold',
    ];

    protected $casts = [
        'email_notifications' => 'boolean',
        'threshold'           => 'decimal:2',
        'currency_code'       => CurrencyEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function scopeWithNotifications(Builder $query): Builder
    {
        return $query->where('email_notifications', true);
    }
}
