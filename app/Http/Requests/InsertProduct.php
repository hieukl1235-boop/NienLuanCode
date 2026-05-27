<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InsertProduct extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',

            'brand' => 'required|exists:brands,id',
            'category' => 'required|exists:categories,id',

            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',

            'has_variant' => 'nullable|boolean',

            // ===== KHÔNG BIẾN THỂ =====
            // 'cost_price' => '',
            'price'      => '',
            'stock'      => '',
            'attributes' => 'nullable|string|max:255',
            'costprice' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',

            // ===== CÓ BIẾN THỂ =====
            'variants' => 'required_if:has_variant,1|array|min:1',


            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.cost_price' => 'required|numeric|min:0',
            'variants.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'variants.*.attributes'     => 'required|array',
            'variants.*.attributes.*'   => 'array',
            'variants.*.discount' =>  'nullable|numeric|min:0|max:100',
        ];
    }
}
