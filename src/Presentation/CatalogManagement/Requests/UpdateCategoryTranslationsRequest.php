<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryTranslationsRequest extends FormRequest
{
    private const SUPPORTED_LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka', 'sr'];

    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    public function rules(): array
    {
        return [
            'locale' => ['required', 'string', 'in:'.implode(',', self::SUPPORTED_LOCALES)],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*.id' => ['required', 'integer', 'exists:categories,id'],
            'categories.*.translation' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'locale.required' => 'The locale field is required.',
            'locale.in' => 'The selected locale is not supported.',
            'categories.required' => 'At least one category translation is required.',
            'categories.*.id.required' => 'Category ID is required.',
            'categories.*.id.exists' => 'The selected category does not exist.',
            'categories.*.translation.required' => 'Translation text is required.',
            'categories.*.translation.max' => 'Translation text cannot exceed 500 characters.',
        ];
    }
}
