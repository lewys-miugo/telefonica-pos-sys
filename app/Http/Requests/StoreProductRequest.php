<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create product');
    }

    public function rules(): array
    {
        return [
            'category_id'        => ['required', 'exists:categories,id'],
            'name'               => ['required', 'string', 'max:255'],
            'sku'                => ['nullable', 'string', 'unique:products,sku'],
            'barcode'            => ['nullable', 'string', 'unique:products,barcode'],
            'brand'              => ['nullable', 'string', 'max:100'],
            'cost_price'         => ['required', 'numeric', 'min:0'],
            'selling_price'      => ['required', 'numeric', 'min:0'],
            'quantity'           => ['required', 'integer', 'min:0'],
            'low_stock_threshold'=> ['integer', 'min:0'],
            'type'               => ['required', 'in:physical,digital'],
            'has_imei'           => ['boolean'],
            'description'        => ['nullable', 'string'],
            'is_active'          => ['boolean'],
        ];
    }
}
