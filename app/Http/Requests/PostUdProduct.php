<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostUdProduct extends FormRequest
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
            'img_main' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'description' => 'nullable|string',
            'brand' => 'required|exists:brands,id',
            'category' => 'required|exists:categories,id',

            'variants' => 'required|array',

            'variants.*.cost_price' => 'required|numeric|min:0',
            'variants.*.price'      => 'required|numeric|min:0',

            'variants.*.quantity'   => 'required|integer|min:0',

            'variants.*.discount'   => 'nullable|numeric|min:0|max:100',
            'variants.*.imgVar'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'variants.*.att' => 'required|array',
            'variants.*.status' => 'required|in:active,inactive',
            'variants.*.att.*' => 'required|integer',

        ];
    }
}
