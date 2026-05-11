<?php

declare(strict_types=1);

namespace App\Http\Requests\Subscription;

use App\Support\Enums\Currency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'bank_id'             => ['nullable', 'integer', 'exists:banks,id'],
            'currency_code'       => ['nullable', new Enum(Currency::class)],
            'email_notifications' => ['boolean'],
            'threshold'           => ['numeric', 'min:0', 'max:100'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if (!$this->bank_id && !$this->currency_code) {
                $v->errors()->add('bank_id', 'At least one of bank_id or currency_code is required.');
            }
        });
    }
}
