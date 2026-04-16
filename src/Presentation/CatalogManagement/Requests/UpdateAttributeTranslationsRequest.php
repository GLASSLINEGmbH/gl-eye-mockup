<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttributeTranslationsRequest extends FormRequest
{
    /**
     * Supported locales for translations
     */
    private const SUPPORTED_LOCALES = [
        'de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka', 'sr',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'locale' => ['required', 'string', 'in:'.implode(',', self::SUPPORTED_LOCALES)],
            'attributes' => ['required', 'array', 'min:1'],
            'attributes.*.id' => ['required', 'integer', 'exists:attributes,id'],
            'attributes.*.translation' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'locale.required' => 'The locale field is required.',
            'locale.in' => 'The selected locale is not supported.',
            'attributes.required' => 'At least one attribute translation is required.',
            'attributes.*.id.required' => 'Each attribute must have an ID.',
            'attributes.*.id.exists' => 'One or more attributes do not exist.',
            'attributes.*.translation.required' => 'Translation text is required for all attributes.',
            'attributes.*.translation.max' => 'Translation text cannot exceed 500 characters.',
        ];
    }
}
