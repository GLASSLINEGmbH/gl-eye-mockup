<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductVariantNameRequest extends FormRequest
{
    private const SUPPORTED_LOCALES = [
        'de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka', 'sr',
    ];

    public function authorize(): bool
    {
        return $this->user()->can('catalog.update');
    }

    public function rules(): array
    {
        return [
            'locale' => ['required', 'string', 'in:'.implode(',', self::SUPPORTED_LOCALES)],
            'name' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'locale.required' => 'The locale field is required.',
            'locale.in' => 'The selected locale is not supported.',
            'name.required' => 'Translation name is required.',
            'name.max' => 'Translation name cannot exceed 500 characters.',
        ];
    }
}
