<?php

namespace Src\Presentation\CatalogManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionResource extends JsonResource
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
        // Handle virtual collections (stdClass) - they don't have Eloquent methods
        if ($this->resource instanceof \stdClass) {
            return $this->transformVirtualCollection();
        }

        return $this->transformEloquentCollection();
    }

    /**
     * Transform a virtual collection (stdClass) like Custom Products system.
     */
    private function transformVirtualCollection(): array
    {
        $translations = (array) ($this->translations ?? []);
        $name = (array) ($this->name ?? []);

        // For virtual collections, name might already be localized
        $localizedNames = $name;
        if (empty($localizedNames)) {
            $localizedNames = ['de' => 'Unknown', 'en' => 'Unknown'];
        }

        return [
            'id' => $this->id,
            'name' => $localizedNames,
            'slug' => $this->slug ?? 'virtual',
            'type' => $this->type ?? 'virtual',
            'category_id' => $this->category_id ?? null,
            'description' => null,
            'offer_text' => null,
            'image' => $this->image_path ?? null,
            'variants_count' => $this->variants_count ?? 0,
            'products_count' => 0,
            'categories_count' => 0,
            'is_virtual' => true,
        ];
    }

    /**
     * Transform an Eloquent Collection model.
     */
    private function transformEloquentCollection(): array
    {
        $translations = $this->translations ?? [];
        $localizedNames = [];
        $localizedDescriptions = [];
        $localizedOfferTexts = [];

        // Extract names, descriptions, and offer-only appendix text from each locale.
        foreach ($translations as $locale => $data) {
            if (isset($data['name'])) {
                $localizedNames[$locale] = $data['name'];
            }
            if (isset($data['description'])) {
                $localizedDescriptions[$locale] = $data['description'];
            }
            if (isset($data['offer_text'])) {
                $localizedOfferTexts[$locale] = $data['offer_text'];
            }
        }

        // Fallback if no translations
        if (empty($localizedNames)) {
            $localizedNames = ['de' => $this->name, 'en' => $this->name];
        }

        return [
            'id' => $this->id,
            'name' => $localizedNames,
            'slug' => $this->slug,
            'type' => $this->type,
            'category_id' => $this->category_id,
            'description' => ! empty($localizedDescriptions) ? $localizedDescriptions : null,
            'offer_text' => ! empty($localizedOfferTexts) ? $localizedOfferTexts : null,
            'image' => $this->when($this->image_path, $this->image_path),
            'variants_count' => $this->whenCounted('variants'),
            'products_count' => $this->whenCounted('products'),
            'categories_count' => $this->when(
                $this->relationLoaded('categories'),
                fn () => $this->categories->count()
            ),
            'is_virtual' => false,
        ];
    }
}
