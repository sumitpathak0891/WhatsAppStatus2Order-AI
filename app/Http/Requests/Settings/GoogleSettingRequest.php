<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class GoogleSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enable_login'       => ['nullable', 'boolean'],
            'enable_sheets'      => ['nullable', 'boolean'],
            'client_id'          => ['nullable', 'string', 'max:300'],
            'client_secret'      => ['nullable', 'string', 'max:300'],
            'sheet_id'           => ['nullable', 'string', 'max:200'],
            'service_account'    => ['nullable', 'file', 'mimes:json', 'max:512'],
        ];
    }
}
