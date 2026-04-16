<?php

declare(strict_types=1);

namespace Src\Presentation\CustomProductManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $customProduct = $this->route('customProduct');

        // Check permission and workspace access
        return $this->user()?->can('custom-products.create')
            && $this->user()?->hasWorkspaceAccess((int) $customProduct->workspace_id);
    }

    public function rules(): array
    {
        $customProductId = $this->route('customProduct')?->id ?? $this->route('customProduct');

        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('custom_products')
                    ->where('workspace_id', $this->user()->getActiveWorkspaceId())
                    ->ignore($customProductId),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'uom_id' => ['required', 'integer', 'exists:unit_of_measures,id'],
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
