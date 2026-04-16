<?php

namespace Src\Presentation\CatalogManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    /**
     * Disable wrapping for Inertia responses
     */
    public static $wrap = null;

    public function toArray(Request $request): array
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
            'code' => $this->code,
            'name' => $localizedNames,
            'original_name' => $translations['en']['name'] ?? $this->name, // Original canonical name (prefer English)
            'type' => $this->type,
            'unit' => $this->unit,
            'translations' => $translations,
            'filterable' => (bool) $this->filterable,
            'active' => $this->active,
        ];
    }
}
