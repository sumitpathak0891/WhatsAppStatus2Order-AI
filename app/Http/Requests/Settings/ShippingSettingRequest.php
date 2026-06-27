<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class ShippingSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enabled'             => ['nullable', 'boolean'],
            'provider'            => ['nullable', 'string', 'in:shiprocket,mock'],
            'shiprocket_email'    => ['nullable', 'email', 'max:200'],
            'shiprocket_password' => ['nullable', 'string', 'max:200'],
            'shiprocket_token'    => ['nullable', 'string', 'max:1000'],
        ];
    }
}
