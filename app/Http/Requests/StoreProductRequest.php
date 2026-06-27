<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999'],
            'cost_price'  => ['nullable', 'numeric', 'min:0'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'sku'         => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'brand'       => ['nullable', 'string', 'max:100'],
            'color'       => ['nullable', 'string', 'max:100'],
            'size'        => ['nullable', 'string', 'max:100'],
            'material'    => ['nullable', 'string', 'max:100'],
            'weight'      => ['nullable', 'string', 'max:50'],
            'status'      => ['required', 'in:draft,active,inactive,out_of_stock'],
            'images'      => ['nullable', 'array', 'max:10'],
            'images.*'    => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.*.max'    => 'Each image must be under 5 MB.',
            'images.*.mimes'  => 'Images must be JPEG, PNG, or WebP.',
        ];
    }
}
