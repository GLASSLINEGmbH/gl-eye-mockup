<?php

declare(strict_types=1);

namespace Src\Presentation\ErrorLogsManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;

/**
 * Form request for updating error log status.
 */
class UpdateErrorStatusRequest extends FormRequest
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
        $statuses = collect(ErrorLogStatus::cases())->map(fn ($s) => $s->value)->implode(',');

        return [
            'status' => ['required', 'string', "in:{$statuses}"],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'A status is required.',
            'status.in' => 'Please select a valid status.',
            'notes.max' => 'Notes cannot exceed 5000 characters.',
        ];
    }
}
