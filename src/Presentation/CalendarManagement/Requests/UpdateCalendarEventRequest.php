<?php

declare(strict_types=1);

namespace Src\Presentation\CalendarManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Src\Domain\Calendar\Enums\EventStatus;
use Src\Domain\Calendar\Enums\EventType;
use Src\Domain\Calendar\Enums\RecurrencePattern;

class UpdateCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['sometimes', 'required', 'date', 'after_or_equal:starts_at'],
            'all_day' => ['boolean'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['nullable', Rule::enum(EventStatus::class)],
            'event_type' => ['sometimes', 'required', Rule::enum(EventType::class)],
            'custom_type_label' => ['nullable', 'string', 'max:100'],
            'recurrence_pattern' => ['nullable', Rule::enum(RecurrencePattern::class)],
            'recurrence_end_date' => ['nullable', 'date', 'after:starts_at'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['integer', 'exists:users,id'],
            'customer_ids' => ['nullable', 'array'],
            'customer_ids.*' => ['integer', 'exists:customers,id'],
            'lead_ids' => ['nullable', 'array'],
            'lead_ids.*' => ['integer', 'exists:leads,id'],
        ];
    }
}
