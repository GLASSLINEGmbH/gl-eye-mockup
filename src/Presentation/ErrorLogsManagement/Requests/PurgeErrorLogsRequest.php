<?php

declare(strict_types=1);

namespace Src\Presentation\ErrorLogsManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for purging error logs within a date range.
 */
class PurgeErrorLogsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('Super Admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'date_from' => ['required', 'date', 'before_or_equal:date_to'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            'confirm' => ['required', 'boolean', 'accepted'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'date_from.required' => 'Please specify a start date.',
            'date_from.before_or_equal' => 'Start date must be before or equal to end date.',
            'date_to.required' => 'Please specify an end date.',
            'date_to.after_or_equal' => 'End date must be after or equal to start date.',
            'confirm.required' => 'Please confirm the deletion.',
            'confirm.accepted' => 'You must confirm the deletion to proceed.',
        ];
    }
}
