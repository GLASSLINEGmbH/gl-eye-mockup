<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled in controller
    }

    public function rules(): array
    {
        return [
            'visited_at' => ['required', 'date'],
            'visited_until' => ['nullable', 'date', 'after_or_equal:visited_at'],
            'protocol' => ['nullable', 'string'],
            'external_participants' => ['nullable', 'string', 'max:500'],
            'participants' => ['nullable', 'array', 'max:5'],
            'participants.*' => ['integer', 'exists:users,id'],
            'industry_id' => ['nullable', 'integer', 'exists:industries,id'],
            'box_given' => ['nullable', 'boolean'],
            'box_types' => ['nullable', 'array'],
            'box_types.*' => ['string', 'in:sample,catalog,marketing,product,other'],
            'visit_type' => ['nullable', 'in:email,telephone,on_site_visit,online_meeting,other'],
        ];
    }
}
