<?php

declare(strict_types=1);

namespace Src\Presentation\UsersManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Src\Domain\Users\Entities\User;

/**
 * Form request for updating an existing user.
 */
final class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->route('user');

        return $user !== null && Gate::allows('update', $user);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:191'],
            'last_name' => ['sometimes', 'required', 'string', 'max:191'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:191',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'roles' => ['sometimes', 'array', 'min:1'],
            'roles.*' => ['required', 'string', 'exists:roles,name'],
            'workspace_ids' => ['sometimes', 'array'],
            'workspace_ids.*' => ['required', 'integer', 'exists:workspaces,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:191'],
            'locale' => ['nullable', 'string', 'in:de,en,ro,pl,bg,ru,fr,cs,it,ka'],
            'receive_notifications' => ['sometimes', 'boolean'],

            'territory_ids' => ['sometimes', 'array'],
            'territory_ids.*' => ['integer', 'exists:regions,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required.'),
            'last_name.required' => __('Last name is required.'),
            'email.required' => __('Email is required.'),
            'email.email' => __('Please enter a valid email address.'),
            'email.unique' => __('This email is already in use.'),
            'roles.min' => __('At least one role is required.'),
        ];
    }
}
