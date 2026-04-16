<?php

declare(strict_types=1);

namespace Src\Presentation\CustomProductManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomProductResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        $uomName = ! empty($this->uom?->translations)
            ? collect($this->uom->translations)->map(fn ($t) => $t['name'] ?? null)->toArray()
            : ['de' => $this->uom?->code ?? '', 'en' => $this->uom?->code ?? ''];

        // Build category_attributes in the format expected by ProductPickerSheet
        // This matches the table-style display used by regular products
        $categoryAttributes = $this->whenLoaded('attributeOptions', function () {
            return $this->attributeOptions->map(function ($opt) {
                // Extract flat name structure from nested translations
                $translations = $opt->attribute->translations ?? [];
                $flatName = [
                    'de' => $translations['de']['name'] ?? $opt->attribute->name,
                    'en' => $translations['en']['name'] ?? $opt->attribute->name,
                    'pl' => $translations['pl']['name'] ?? $opt->attribute->name,
                ];

                return [
                    'code' => $opt->attribute->code,
                    'name' => $flatName,
                    'value_default' => $opt->getLocalizedLabel(),
                    'unit' => $opt->attribute->unit,
                    'visible' => true,
                ];
            })->toArray();
        }, []);

        return [
            'id' => $this->id,
            'custom_product_id' => $this->id,
            'is_custom' => true,
            'sku' => $this->sku,
            'name' => ['de' => $this->name, 'en' => $this->name, 'pl' => $this->name],
            'description' => $this->description,
            'image_path' => $this->image_path,
            'unit_price' => (float) $this->unit_price,
            'uom' => $this->uom ? [
                'id' => $this->uom->id,
                'code' => $this->uom->code,
                'symbol' => $this->uom->symbol,
                'name' => $uomName,
            ] : null,
            'price' => [
                'unit_price' => (float) $this->unit_price,
                'amount' => (float) $this->unit_price,
            ],
            'attribute_options' => [],
            'category_attributes' => $categoryAttributes,
            'active' => $this->active,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
