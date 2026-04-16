<?php

declare(strict_types=1);

namespace Src\Presentation\PricingManagement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePriceListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add proper authorization logic if needed
    }

    public function rules(): array
    {
        return [
            'workspace_id' => ['required', 'integer', 'exists:workspaces,id'],
            'name' => ['required', 'string', 'max:255'],
            'currency' => ['required', 'string', 'size:3'],
            'is_default' => ['boolean'],
            'active' => ['boolean'],
        ];
    }
}
