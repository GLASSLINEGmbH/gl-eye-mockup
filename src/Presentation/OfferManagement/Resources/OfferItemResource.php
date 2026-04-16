<?php

declare(strict_types=1);

namespace Src\Presentation\OfferManagement\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Src\Presentation\CatalogManagement\Resources\ProductVariantResource;

class OfferItemResource extends JsonResource
{
    public function toArray($request): array
    {
        $isCustomProduct = $this->custom_product_id !== null;

        return [
            'id' => $this->id,
            'offer_id' => $this->offer_id,
            'product_id' => $this->product_id,
            'product_variant_id' => $this->product_variant_id,
            'custom_product_id' => $this->custom_product_id,
            'is_custom' => $isCustomProduct,
            'name' => $this->name,
            'quantity' => (float) $this->quantity,
            'uom' => $this->uom,
            'unit_price' => (float) $this->unit_price,
            'discount' => (float) $this->discount,
            'delivery_length' => $this->delivery_length,
            'variant_attributes' => $this->variant_attributes,
            'price_net' => (float) $this->price_net,
            'discount_value' => (float) $this->discount_value,
            'price_total_net' => (float) $this->price_total_net,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Include variant relationship for frontend display
            // For custom products, build a variant-like structure from the custom product
            'variant' => $this->buildVariantData($isCustomProduct),
        ];
    }

    /**
     * Build variant data for frontend display.
     * For custom products, creates a structure compatible with ProductVariant display.
     */
    private function buildVariantData(bool $isCustomProduct): ?array
    {
        if ($isCustomProduct && $this->customProduct) {
            $cp = $this->customProduct;

            return [
                'id' => $cp->id,
                'custom_product_id' => $cp->id,
                'is_custom' => true,
                'sku' => $cp->sku,
                'name' => ['de' => $cp->name, 'en' => $cp->name, 'pl' => $cp->name],
                'image_path' => $cp->image_path,
                'uom' => $cp->uom ? [
                    'id' => $cp->uom->id,
                    'code' => $cp->uom->code,
                    'symbol' => $cp->uom->symbol,
                ] : null,
                'price' => [
                    'unit_price' => (float) $cp->unit_price,
                    'amount' => (float) $cp->unit_price,
                ],
                'category_attributes' => $this->variant_attributes ?? [],
            ];
        }

        if ($this->productVariant) {
            return (new ProductVariantResource($this->productVariant))->resolve();
        }

        return null;
    }
}
