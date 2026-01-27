<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name'=> 'nullable|string|max:255',
            'shipping_fee'=>'nullable|numeric|min:0',
            'discount_amount'=>'nullable|numeric|min:0',
            'shipping_address'=>'nullable|string|max:500',
            'phone_number'=>'nullable|string|max:20'
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'product_id.required'=>'Product required',
    //         'customer_name.required'=>'Customer name required',
    //         'quantity.required'=>'Quantity required',
    //         'quantity.min'=>'Must be at least 1',
    //         'shipping_address.required'=>'Shipping address is required',
    //         'phone_number.required'=>'Phone number is required'
    //     ];
    // }
}
