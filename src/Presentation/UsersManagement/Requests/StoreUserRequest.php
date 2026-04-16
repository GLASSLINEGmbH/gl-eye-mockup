<?php

declare(strict_types=1);

namespace Src\Presentation\UsersManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;
use Src\Domain\Users\Entities\User;

/**
 * Form request for creating a new user.
 */
final class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'last_name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['nullable', 'string', Password::min(8)->mixedCase()->numbers()],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', 'exists:roles,name'],
            'workspace_ids' => ['required', 'array', 'min:1'],
            'workspace_ids.*' => ['required', 'integer', 'exists:workspaces,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:191'],
            'locale' => ['nullable', 'string', 'in:de,en,ro,pl,bg,ru,fr,cs,it,ka'],
            'receive_notifications' => ['sometimes', 'boolean'],

            'territory_ids' => ['sometimes', 'array'],
            'territory_ids.*' => ['integer', 'exists:regions,id'],

            'access_to_leads' => ['sometimes', 'boolean'],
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
            'password.required' => __('Password is required.'),
            'roles.required' => __('At least one role is required.'),
            'roles.min' => __('At least one role is required.'),
            'workspace_ids.required' => __('At least one workspace is required.'),
            'workspace_ids.min' => __('At least one workspace is required.'),
        ];
    }
}
