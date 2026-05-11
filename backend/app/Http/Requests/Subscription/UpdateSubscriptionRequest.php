<?php

declare(strict_types=1);

namespace App\Http\Requests\Subscription;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'email_notifications' => ['sometimes', 'boolean'],
            'threshold'           => ['sometimes', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
