<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create sale');
    }

    public function rules(): array
    {
        return [
            'customer_name'    => ['nullable', 'string', 'max:255'],
            'customer_phone'   => ['nullable', 'string', 'max:20'],
            'payment_method'   => ['required', 'in:cash,mpesa,card'],
            'mpesa_reference'  => ['required_if:payment_method,mpesa', 'nullable', 'string'],
            'amount_paid'      => ['required', 'numeric', 'min:0'],
            'discount_type'    => ['nullable', 'in:percentage,fixed'],
            'discount_value'   => ['nullable', 'numeric', 'min:0'],
            'notes'            => ['nullable', 'string'],
            'items'            => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
