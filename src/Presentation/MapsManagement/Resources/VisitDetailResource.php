<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Domain\Maps\Entities\MapVisit;

/**
 * @mixin MapVisit
 */
class VisitDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'visited_at' => $this->visited_at?->toISOString(),
            'visited_until' => $this->visited_until?->toISOString(),
            'type' => $this->visit_type?->value,
            'protocol' => $this->protocol,
            'external_participants' => $this->external_participants,
            'box_given' => $this->box_given,
            'box_types' => $this->box_types,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Creator
            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),

            // Internal participants
            'participants' => $this->whenLoaded('participants', fn () => $this->participants->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ])
            ),

            // Industry
            'industry' => $this->whenLoaded('industry', fn () => [
                'id' => $this->industry->id,
                'name' => $this->industry->name,
            ]),

            // Related customer or lead
            'visitable' => $this->whenLoaded('visitable', fn () => [
                'id' => $this->visitable->id,
                'type' => $this->isCustomerVisit() ? 'customer' : 'lead',
                'name' => $this->visitable->name ?? null,
                'company' => $this->visitable->company ?? null,
                'city' => $this->visitable->city ?? null,
                'country' => $this->visitable->country?->name ?? null,
                'country_id' => $this->visitable->country_id ?? null,
                'email' => $this->visitable->email ?? null,
                'phone' => $this->visitable->phone ?? null,
                'industry' => $this->visitable->industry?->name ?? null,
            ]),
        ];
    }
}
