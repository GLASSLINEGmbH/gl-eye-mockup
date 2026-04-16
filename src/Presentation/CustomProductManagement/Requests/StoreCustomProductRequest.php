<?php

declare(strict_types=1);

namespace Src\Presentation\CustomProductManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('custom-products.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('custom_products')
                    ->where('workspace_id', $this->user()->getActiveWorkspaceId()),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'uom_id' => ['required', 'integer', 'exists:unit_of_measures,id'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.name' => ['required_with:attributes', 'string', 'max:255'],
            'attributes.*.value' => ['required_with:attributes', 'string', 'max:255'],
            'attributes.*.unit' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.required', ['attribute' => 'name']),
            'name.max' => __('validation.max.string', ['attribute' => 'name', 'max' => 255]),
            'sku.unique' => __('validation.unique', ['attribute' => 'SKU']),
            'unit_price.required' => __('validation.required', ['attribute' => 'unit price']),
            'unit_price.numeric' => __('validation.numeric', ['attribute' => 'unit price']),
            'unit_price.min' => __('validation.min.numeric', ['attribute' => 'unit price', 'min' => 0]),
            'uom_id.required' => __('validation.required', ['attribute' => 'unit of measure']),
            'uom_id.exists' => __('validation.exists', ['attribute' => 'unit of measure']),
        ];
    }
}
