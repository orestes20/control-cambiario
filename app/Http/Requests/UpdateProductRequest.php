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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_cost_usd' => 'required|numeric|min:0',
            'profit_margin' => 'required|numeric|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'presentations' => 'required|array|min:1',
            'presentations.*.presentation_name' => 'required|string|max:255',
            'presentations.*.unit_weight_grams' => 'nullable|numeric|min:0',
            'presentations.*.unit_volume_ml' => 'nullable|numeric|min:0',
            'presentations.*.stock_quantity' => 'required|integer|min:0',
        ];
    }
}
