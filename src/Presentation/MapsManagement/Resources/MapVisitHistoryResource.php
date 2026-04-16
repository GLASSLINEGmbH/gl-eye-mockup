<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MapVisitHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'visited_at' => Carbon::parse($this['visited_at'])->toISOString(),
            'visited_until' => isset($this['visited_until']) ? Carbon::parse($this['visited_until'])->toISOString() : null,
            'user' => [
                'name' => $this['user']['name'] ?? 'Unknown',
            ],
            'protocol' => $this['protocol'],
            'external_participants' => $this['external_participants'],
            'participants' => collect($this['participants'] ?? [])->map(fn ($p) => $p['id']),
            'industry_id' => $this['industry_id'],
            'industry' => $this['industry']['name'] ?? null,
            'box_given' => $this['box_given'],
            'box_types' => $this['box_types'] ?? [],
            'type' => $this['visit_type'],
        ];
    }
}
