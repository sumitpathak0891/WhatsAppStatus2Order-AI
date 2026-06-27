<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class WhatsAppSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enabled'          => ['nullable', 'boolean'],
            'business_number'  => ['nullable', 'string', 'max:20'],
            'phone_number_id'  => ['nullable', 'string', 'max:50'],
            'access_token'     => ['nullable', 'string', 'max:1000'],
            'verify_token'     => ['nullable', 'string', 'max:200'],
            'webhook_secret'   => ['nullable', 'string', 'max:200'],
        ];
    }
}
