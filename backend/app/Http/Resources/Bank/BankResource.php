<?php

declare(strict_types=1);

namespace App\Http\Resources\Bank;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'slug'          => $this->slug,
            'description'   => $this->description,
            'logo_url'      => $this->logo_url,
            'website'       => $this->website,
            'rating'        => $this->rating,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'legal_address' => $this->legal_address,
            'created_at'    => $this->created_at,
        ];
    }
}
