<?php

namespace Src\Presentation\CatalogManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $name = ! empty($this->translations)
            ? collect($this->translations)->map(fn ($t) => $t['name'] ?? null)->toArray()
            : ['de' => $this->name ?? '', 'en' => $this->name ?? ''];

        return [
            'id' => $this->id,
            'name' => $name,
            'slug' => $this->slug,
            'description' => collect($this->translations)->map(fn ($t) => $t['description'] ?? null)->toArray(),
            'main_image' => $this->main_image_path, // Check entity property name
            'category_id' => $this->categories->first()->id ?? null, // Primary category?
            'variants' => $this->relationLoaded('variants')
                ? ProductVariantResource::collection($this->variants)->resolve()
                : [],
        ];
    }
}
