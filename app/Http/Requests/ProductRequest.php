<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'name'           => 'required|string|max:255',

            
            'code' => [
                'required',
                Rule::unique('products')->ignore($this->route('product'))
            ],

            'category_id'    => 'required|exists:categories,id',
            'supplier_id'    => 'nullable|exists:suppliers,id',
            'description'    => 'nullable|string',
            'unit'           => 'required|string|max:20',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'min_stock'      => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active'      => 'boolean',
        ];
    }
}