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
            'name'=>'required|string|max:255',
            'description'=>'required|string|max:1000',
            'price'=>'required|numeric|min:0',
            'stock'=>'required|integer|min:0',
            'category_id'=>'required|exists:categories,id',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'=>'Product name required',
            'price.required'=>'Price required',
            'price.numeric'=>'Price must be a number',
            'price.min'=>'Price cannot be negative',
            'stock.required'=>'Stock quantity required',
            'stock.integer'=>'Stock quantity must be a whole number',
            'stock.min'=>'Stock cannot be negative',
            'category_id.required'=>'Please select a category',
            'category_id.exists'=>'Selected category does not exist',
            'image.image'=> 'Image must be an image',
            'image.mimes'=> 'Image must be jpeg, png, jpg or gif',
            'image.max'=> 'Image must be less than 2MB'
        ];
    }


}
