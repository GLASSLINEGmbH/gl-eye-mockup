<?php

namespace Src\Presentation\CatalogManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        $variantName = ! empty($this->translations)
            ? collect($this->translations)->map(fn ($t) => $t['name'] ?? null)->toArray()
            : ['de' => $this->name ?? '', 'en' => $this->name ?? ''];

        $uomName = ! empty($this->uom->translations)
            ? collect($this->uom->translations)->map(fn ($t) => $t['name'] ?? null)->toArray()
            : ['de' => $this->uom->name ?? $this->uom->code, 'en' => $this->uom->name ?? $this->uom->code];

        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'name' => $variantName, // Send all translations to frontend
            'image_path' => $this->image_path,
            'uom' => [
                'id' => $this->uom->id,
                'code' => $this->uom->code,
                'symbol' => $this->uom->symbol,
                'name' => $uomName,
            ],
            'price' => $this->relationLoaded('resolved_price') && $this->resolved_price ? [
                'amount' => (float) $this->resolved_price->amount,
                'currency' => $this->resolved_price->priceList->currency ?? 'EUR', // Need to ensure priceList loaded or available
                'min_quantity' => $this->resolved_price->min_quantity,
            ] : null,
            'selected_options' => $this->getSelectedAttributes(),
            'category_attributes' => $this->getSelectedAttributes()->map(function ($attr) {
                // Pass raw attribute_name (array or string) to frontend for client-side localization
                return [
                    'code' => $attr['attribute_code'],
                    'name' => $attr['attribute_name'],
                    'value_default' => $attr['value'],
                    'visible' => true,
                    'unit' => null, // Optional
                ];
            }),
            'dimensions' => $this->getDimensions(),
            'volume' => $this->getVolume(),
        ];
    }
}
