<?php

declare(strict_types=1);

namespace Src\Presentation\CalendarManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Domain\Calendar\Entities\CalendarEvent;

/**
 * @mixin CalendarEvent
 */
class CalendarEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'all_day' => $this->all_day,
            'color' => $this->getEffectiveColor(),
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
                'color' => $this->status->color(),
            ],
            'event_type' => [
                'value' => $this->event_type->value,
                'label' => $this->event_type->label(),
                'color' => $this->event_type->color(),
            ],
            'custom_type_label' => $this->custom_type_label,
            'source_type' => $this->source_type->value,
            'source_id' => $this->source_id,
            'is_from_visit' => $this->isFromVisit(),
            'recurrence_pattern' => [
                'value' => $this->recurrence_pattern->value,
                'label' => $this->recurrence_pattern->label(),
            ],
            'recurrence_end_date' => $this->recurrence_end_date?->toDateString(),
            'is_recurring' => $this->isRecurring(),
            'created_by' => $this->created_by,
            'creator' => $this->whenLoaded('creator', fn () => [
                'id' => $this->creator->id,
                'name' => $this->creator->name,
                'email' => $this->creator->email,
            ]),
            'can_edit' => $request->user()?->can('update', $this->resource),
            'can_delete' => $request->user()?->can('delete', $this->resource),
            'participants' => $this->whenLoaded('participants', fn () => $this->participants->map(fn ($p) => [
                'id' => $p->id,
                'type' => class_basename($p->participant_type),
                'participant_id' => $p->participant_id,
                'role' => [
                    'value' => $p->role->value,
                    'label' => $p->role->label(),
                ],
                'status' => [
                    'value' => $p->status->value,
                    'label' => $p->status->label(),
                ],
                'display_name' => $p->getDisplayName(),
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
