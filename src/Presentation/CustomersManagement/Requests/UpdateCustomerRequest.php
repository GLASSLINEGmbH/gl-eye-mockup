<?php

declare(strict_types=1);

namespace Src\Presentation\CustomersManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Src\Domain\Customers\Enums\Salutation;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // TODO: Add authorization logic
    }

    public function rules(): array
    {
        // robustly resolve the customer to get the context
        $route = $this->route();
        $routeParam = $route->parameter('customer') ?? $route->parameter('id') ?? $this->id;
        $customerId = ($routeParam instanceof \Illuminate\Database\Eloquent\Model)
            ? $routeParam->id
            : (int) $routeParam;

        $targetWorkspaceId = \Illuminate\Support\Facades\Auth::user()?->current_workspace_id ?? 1;

        // If we have a valid customer ID, trust its workspace over the session
        if ($customerId) {
            $existingCustomer = \Src\Domain\Customers\Entities\Customer::query()
                ->withoutGlobalScopes()
                ->find($customerId);

            if ($existingCustomer) {
                $targetWorkspaceId = $existingCustomer->workspace_id;
            }
        }

        return [
            // Basic customer fields
            'email' => [
                'sometimes',
                'required', // Email now required
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($targetWorkspaceId, $customerId) {
                    $exists = \Src\Domain\Customers\Entities\Customer::query()
                        ->withoutGlobalScopes()
                        ->where('workspace_id', $targetWorkspaceId)
                        ->where('email', trim((string) $value))
                        ->where('id', '!=', $customerId)
                        ->exists();

                    if ($exists) {
                        $fail('A customer with this email address already exists in this workspace.');
                    }
                },
            ],
            'name' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'salutation' => ['nullable', 'string', 'in:'.implode(',', array_column(Salutation::cases(), 'value'))],
            'phone' => ['nullable', 'string', 'max:50'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'fax' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'vat_number' => ['nullable', 'string', 'max:100'],
            'vat_id_number' => ['nullable', 'string', 'max:100'],
            'customer_type_id' => ['nullable', 'exists:customer_types,id'],
            'industry_id' => ['nullable', 'exists:industries,id'],
            'country_id' => ['nullable', 'exists:countries,id'],

            'message' => ['nullable', 'string'],

            // Address fields
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'state' => ['nullable', 'string', 'max:255'],
            'address_country_id' => ['required', 'exists:countries,id'],

            // Preference fields
            'payment_term_type_id' => ['nullable', 'exists:payment_term_types,id'],
            'delivery_term_type_id' => ['nullable', 'exists:delivery_term_types,id'],
            'shipping_method_type_id' => ['nullable', 'exists:shipping_method_types,id'],
            'preferred_contact_method' => ['nullable', 'string', 'max:20'],

            // Discounts
            'discounts' => ['nullable', 'array'],
            'discounts.*' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'A customer with this email address already exists in this workspace.',
            'website.url' => 'Please provide a valid website URL.',
            'customer_type_id.exists' => 'Selected customer type is invalid.',
            'industry_id.exists' => 'Selected industry is invalid.',
            'country_id.exists' => 'Selected country is invalid.',
            'address_country_id.exists' => 'Selected address country is invalid.',
            'payment_term_type_id.exists' => 'Selected payment term is invalid.',
            'delivery_term_type_id.exists' => 'Selected delivery term is invalid.',
            'shipping_method_type_id.exists' => 'Selected shipping method is invalid.',
            'discounts.*.min' => 'Discount percentage must be at least 0.',
            'discounts.*.max' => 'Discount percentage cannot exceed 100.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Ensure at least company OR name is provided (in addition to email)
            if (! $this->filled('company') && ! $this->filled('name')) {
                $validator->errors()->add(
                    'company',
                    'Either Company Name or Person Name is required.'
                );
            }
        });
    }
}
