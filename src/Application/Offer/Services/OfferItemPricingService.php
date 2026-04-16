<?php

declare(strict_types=1);

namespace Src\Application\Offer\Services;

use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Pricing\Repositories\PriceRepositoryInterface;

/**
 * Service for populating OfferItem with product variant data and pricing.
 */
class OfferItemPricingService
{
    public function __construct(
        private readonly PriceRepositoryInterface $priceRepository
    ) {}

    /**
     * Populate an OfferItem with data from a ProductVariant.
     * Fetches the appropriate price based on the offer's price list and country.
     *
     * @param  OfferItem  $item  The offer item to populate
     * @param  ProductVariant  $variant  The product variant
     * @param  int  $priceListId  The price list ID from the offer
     * @param  int  $countryId  The country ID from the offer
     * @param  int  $currencyId  The currency ID from the offer
     * @return OfferItem The populated item
     */
    public function populateFromVariant(
        OfferItem $item,
        ProductVariant $variant,
        int $priceListId,
        int $countryId,
        int $currencyId
    ): OfferItem {
        // Load necessary relationships
        $variant->load(['product', 'uom']);

        // Set product references
        $item->product_id = $variant->product_id;
        $item->product_variant_id = $variant->id;

        // Set product name (use variant name or fall back to product name)
        $item->name = $variant->getLocalizedName();

        // Set unit of measure
        $item->uom = $variant->uom->symbol ?? $variant->uom->code ?? null;

        // Fetch unit price from price repository
        $price = $this->priceRepository->findActivePrice(
            variantId: $variant->id,
            countryId: $countryId,
            currencyId: $currencyId,
            priceListId: $priceListId
        );

        if ($price) {
            $item->unit_price = $price->amount;
        } else {
            // Fallback: Try to get a default price for this variant
            $defaultPrice = $this->priceRepository->findDefaultPrice(
                variantId: $variant->id,
                countryId: $countryId,
                currencyId: $currencyId
            );

            $item->unit_price = $defaultPrice?->amount ?? 0;
        }

        // Store variant attributes as JSON (for reference/display)
        $item->variant_attributes = $variant->getSelectedAttributes()->toArray();

        // Recalculate pricing
        $item->recalculatePricing();

        return $item;
    }

    /**
     * Update the price of an OfferItem if the price list or context has changed.
     */
    public function updateItemPrice(
        OfferItem $item,
        int $priceListId,
        int $countryId,
        int $currencyId
    ): OfferItem {
        if (! $item->product_variant_id) {
            return $item;
        }

        $price = $this->priceRepository->findActivePrice(
            variantId: $item->product_variant_id,
            countryId: $countryId,
            currencyId: $currencyId,
            priceListId: $priceListId
        );

        if ($price) {
            $item->unit_price = $price->amount;
            $item->recalculatePricing();
        }

        return $item;
    }
}
