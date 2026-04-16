<?php

declare(strict_types=1);

namespace Src\Presentation\WorkspaceManagement\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkspaceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'translations' => $this->translations,
            'country' => [
                'id' => $this->country->id,
                'name' => $this->country->name,
                'code' => $this->country->code,
                'locale' => $this->country->locale,
                'translations' => $this->country->translations,
                'currency' => [
                    'code' => $this->country->currency->code,
                    'symbol' => $this->country->currency->symbol,
                ],
            ],
        ];
    }
}
