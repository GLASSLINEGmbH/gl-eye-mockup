<?php

declare(strict_types=1);

namespace Src\Presentation\ContactPartnersManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

/**
 * Form request for updating an existing contact partner.
 */
final class UpdateContactPartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $contactPartner = $this->route('contactPartner');

        if (is_numeric($contactPartner)) {
            $contactPartner = \Src\Domain\ContactPartners\Entities\ContactPartner::find($contactPartner);
        }

        return $contactPartner && Gate::allows('update', $contactPartner);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'workspace_id' => ['nullable', 'integer', 'exists:workspaces,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'fax' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'], // 2MB max
            'image_path' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required.'),
            'email.email' => __('Please enter a valid email address.'),
        ];
    }
}
