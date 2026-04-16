<?php

namespace Src\Presentation\CatalogManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Disable wrapping for Inertia responses
     */
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        // Handle virtual categories (stdClass) - they don't have Eloquent methods
        if ($this->resource instanceof \stdClass) {
            return $this->transformVirtualCategory();
        }

        return $this->transformEloquentCategory();
    }

    /**
     * Transform a virtual category (stdClass) like Custom Products.
     */
    private function transformVirtualCategory(): array
    {
        $translations = (array) ($this->translations ?? []);
        $name = (array) ($this->name ?? []);

        // For virtual categories, name is already localized
        $localizedNames = $name;
        if (empty($localizedNames)) {
            $localizedNames = ['de' => 'Unknown', 'en' => 'Unknown'];
        }

        $products = [];
        if (isset($this->products)) {
            $products = collect($this->products)->map(fn ($p) => (array) $p)->values()->all();
        }

        return [
            'id' => $this->id,
            'name' => $localizedNames,
            'original_name' => $localizedNames['en'] ?? $localizedNames['de'] ?? 'Unknown',
            'slug' => $this->slug ?? 'virtual',
            'type' => $this->type ?? 'virtual',
            'translations' => $translations,
            'collections_count' => 0,
            'variants_count' => $this->variants_count ?? 0,
            'image' => $this->image_path ?? null,
            'is_virtual' => true,
            'products' => $products,
        ];
    }

    /**
     * Transform an Eloquent Category model.
     */
    private function transformEloquentCategory(): array
    {
        $translations = $this->translations ?? [];
        $localizedNames = [];

        // Extract just the 'name' from each locale in translations
        foreach ($translations as $locale => $data) {
            if (isset($data['name'])) {
                $localizedNames[$locale] = $data['name'];
            }
        }

        // Fallback if no translations
        if (empty($localizedNames)) {
            $localizedNames = ['de' => $this->name, 'en' => $this->name];
        }

        return [
            'id' => $this->id,
            'name' => $localizedNames,
            'original_name' => $translations['en']['name'] ?? $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'translations' => $translations,
            'collections_count' => $this->whenCounted('collections'),
            'variants_count' => $this->variants_count ?? 0,
            'image' => $this->when($this->image_path, $this->image_path),
            'is_virtual' => false,
            'products' => $this->when(
                $this->relationLoaded('products'),
                fn () => ProductVariantResource::collection($this->products)->resolve()
            ),
        ];
    }
}
