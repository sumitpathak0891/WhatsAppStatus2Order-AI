<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999'],
            'cost_price'  => ['nullable', 'numeric', 'min:0'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'sku'         => ['nullable', 'string', 'max:100', "unique:products,sku,{$productId}"],
            'brand'       => ['nullable', 'string', 'max:100'],
            'color'       => ['nullable', 'string', 'max:100'],
            'size'        => ['nullable', 'string', 'max:100'],
            'material'    => ['nullable', 'string', 'max:100'],
            'weight'      => ['nullable', 'string', 'max:50'],
            'status'      => ['required', 'in:draft,active,inactive,out_of_stock'],
        ];
    }
}
