<?php

declare(strict_types=1);

namespace App\Http\Resources\Bank;

use App\Models\Bank;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankDetailResource extends JsonResource
{
    public function __construct(
        private readonly Bank $bank,
        private readonly Collection $rates,
        private readonly Collection $branches,
    ) {
        parent::__construct($bank);
    }

    public function toArray(Request $request): array
    {
        return [
            'data' => [
                'id'            => $this->bank->id,
                'name'          => $this->bank->name,
                'slug'          => $this->bank->slug,
                'description'   => $this->bank->description,
                'logo_url'      => $this->bank->logo_url,
                'website'       => $this->bank->website,
                'rating'        => $this->bank->rating,
                'email'         => $this->bank->email,
                'phone'         => $this->bank->phone,
                'legal_address' => $this->bank->legal_address,
                'rates'         => $this->rates->map(fn ($r) => [
                    'currency_code' => $r->currency_code instanceof \BackedEnum ? $r->currency_code->value : $r->currency_code,
                    'buy_rate'      => (float) $r->buy_rate,
                    'sell_rate'     => (float) $r->sell_rate,
                    'fetched_at'    => $r->fetched_at,
                ])->values(),
                'branches_count' => $this->branches->count(),
                'branches'       => $this->branches->take(20)->map(fn ($b) => [
                    'id'        => $b->id,
                    'name'      => $b->name,
                    'address'   => $b->address,
                    'city'      => $b->city,
                    'latitude'  => $b->latitude,
                    'longitude' => $b->longitude,
                    'phone'     => $b->phone,
                ])->values(),
            ],
        ];
    }
}
