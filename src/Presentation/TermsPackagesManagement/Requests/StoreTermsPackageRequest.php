<?php

namespace Src\Presentation\TermsPackagesManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTermsPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Can add authorization logic later
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'payment_term_type_id' => ['required', 'integer', 'exists:payment_term_types,id'],
            'delivery_term_type_id' => ['nullable', 'integer', 'exists:delivery_term_types,id'],
            'shipping_method_type_id' => ['nullable', 'integer', 'exists:shipping_method_types,id'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }
}
