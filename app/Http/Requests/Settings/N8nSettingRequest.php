<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class N8nSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enabled'        => ['nullable', 'boolean'],
            'base_url'       => ['nullable', 'url', 'max:300'],
            'webhook_secret' => ['nullable', 'string', 'max:200'],
            'workflow_name'  => ['nullable', 'string', 'max:100'],
        ];
    }
}
