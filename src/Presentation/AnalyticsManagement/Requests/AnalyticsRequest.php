<?php

declare(strict_types=1);

namespace Src\Presentation\AnalyticsManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AnalyticsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request
     */
    public function authorize(): bool
    {
        // TODO: Implement proper authorization (admin-only or seller can see own stats)
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'start' => ['nullable', 'date', 'required_with:end'],
            'end' => ['nullable', 'date', 'required_with:start', 'after_or_equal:start'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    /**
     * Get custom messages for validator errors
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'end.after_or_equal' => 'End date must be after or equal to start date.',
            'user_id.exists' => 'The selected user does not exist.',
        ];
    }
}
