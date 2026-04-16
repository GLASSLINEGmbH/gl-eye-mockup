<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMapFieldsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled in controller
    }

    public function rules(): array
    {
        return [
            'map_visited' => ['nullable', 'boolean'],
            'map_last_visited_at' => ['nullable', 'date'],
            'map_notes' => ['nullable', 'string'],
            'industry_id' => ['nullable', 'integer', 'exists:industries,id'],
        ];
    }
}
