<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class AiSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enabled'        => ['nullable', 'boolean'],
            'provider'       => ['required', 'string', 'in:claude,openai,gemini'],
            'claude_api_key' => ['nullable', 'string', 'max:500'],
            'openai_api_key' => ['nullable', 'string', 'max:500'],
            'gemini_api_key' => ['nullable', 'string', 'max:500'],
            'model'          => ['nullable', 'string', 'max:100'],
            'max_tokens'     => ['nullable', 'integer', 'min:256', 'max:8192'],
        ];
    }
}
