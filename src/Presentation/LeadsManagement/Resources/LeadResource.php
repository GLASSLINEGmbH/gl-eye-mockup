<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\Leads\Data\LeadData;

class LeadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // We can simply return the DTO array or customize it
        // Since we are using Spatie LeadData, it serializes well.
        /** @var \Src\Domain\Leads\Entities\Lead $this */

        return [
            'id' => $this->id,
            'total_visits' => (int) $this->sessions_sum_clicks,
            'total_duration_seconds' => (int) $this->sessions_sum_duration_seconds,
            'company' => $this->company ? [
                'id' => $this->company->id,
                'name' => $this->company->name,
                'website' => $this->company->website,
                'zip' => $this->company->zip,
                'city' => $this->company->city,
                'state' => $this->company->state,
                'country_code' => $this->company->country_code,
                'is_customer' => $this->company->is_customer,
                'is_favorite' => $this->company->is_favorite,
            ] : null,
            'company_name' => $this->company?->name ?? 'Unknown Company',
            'company_zip' => $this->company?->zip,
            'company_city' => $this->company?->city,
            'company_state' => $this->company?->state,
            'company_is_customer' => $this->company?->is_customer,
            'contact_name' => $this->contact_name,
            'email' => $this->contact_email ?: $this->company?->email,
            'phone' => $this->contact_phone ?: $this->company?->phone,
            'website' => $this->company?->website,
            'region' => $this->company?->region?->name,
            'status' => $this->status,
            'priority' => $this->priority,
            'status_label' => $this->status->label(),
            'priority_label' => $this->priority->label(),
            'status_color' => $this->status->color(),
            'priority_color' => $this->priority->color(),
            'is_blocked' => $this->is_blocked,
            'imported_at' => $this->imported_at,
            'assigned_users' => $this->assignedUsers->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'avatar_url' => $user->avatar_url,
            ]),
            'assigned_to' => null, // Deprecated or kept for backward compat? Keeping null for now to force usage of assigned_users
            'created_at' => $this->created_at?->diffForHumans(),
        ];
    }
}
