<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'name'=>'nullable|string|max:255',
            'description'=>'nullable|string|max:1000',
            'price'=>'nullable|numeric|min:0',
            'stock'=>'nullable|integer|min:0',
            'category_id'=>'nullable|integer|min:0'
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'name.required'=>'Product name required',
    //         'price.required'=>'Price required',
    //         'price.numeric'=>'Price must be a number',
    //         'price.min'=>'Price cannot be negative',
    //         'stock.required'=>'Stock quantity required',
    //         'stock.integer'=>'Stock quantity must be a whole number',
    //         'stock.min'=>'Stock cannot be negative'
    //     ];
    // }


}
