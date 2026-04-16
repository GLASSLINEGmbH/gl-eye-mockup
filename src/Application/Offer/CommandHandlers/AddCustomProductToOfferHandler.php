<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\Offer\Commands\AddCustomProductToOfferCommand;
use Src\Domain\CustomProduct\Repositories\CustomProductRepositoryInterface;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Offer\Repositories\OfferItemRepositoryInterface;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class AddCustomProductToOfferHandler implements CommandHandler
{
    public function __construct(
        private OfferItemRepositoryInterface $offerItemRepository,
        private OfferRepositoryInterface $offerRepository,
        private CustomProductRepositoryInterface $customProductRepository,
    ) {}

    public function handle(AddCustomProductToOfferCommand $command): OfferItem
    {
        $offer = $this->offerRepository->findById($command->offerId);
        if (! $offer) {
            throw new \DomainException('Offer not found');
        }

        $customProduct = $this->customProductRepository->findById($command->customProductId);
        if (! $customProduct) {
            throw new \DomainException('Custom product not found');
        }

        // Load attribute options for variant_attributes
        $customProduct->load('attributeOptions.attribute');

        // Build variant_attributes from custom product's attribute options
        // Flatten translations from { de: { name: 'X' } } to { de: 'X' } for frontend compatibility
        $variantAttributes = $customProduct->attributeOptions->map(function ($opt) {
            $translations = $opt->attribute->translations ?? [];
            $flatName = [
                'de' => $translations['de']['name'] ?? $opt->attribute->name,
                'en' => $translations['en']['name'] ?? $opt->attribute->name,
                'pl' => $translations['pl']['name'] ?? $opt->attribute->name,
            ];

            return [
                'attribute_code' => $opt->attribute->code,
                'attribute_name' => $flatName,
                'value' => $opt->value,
                'label' => $opt->getLocalizedLabel(),
                'unit' => $opt->attribute->unit,
            ];
        })->toArray();

        // Price comes directly from CustomProduct entity (no PricingService needed)
        $unitPrice = (float) $customProduct->unit_price;
        $uom = $customProduct->uom?->code ?? 'Stk';

        // Calculate pricing
        $quantity = $command->quantity;
        $discount = $command->discount ?? 0.0;

        // For custom products, we use piece-based pricing by default
        $baseTotal = $unitPrice * $quantity;

        $discountValue = $baseTotal * ($discount / 100);
        $priceNet = $baseTotal - $discountValue;

        // Get translated name based on workspace locale
        $workspaceLocale = $offer->workspace?->country?->getLocale() ?? 'de';
        $translatedName = $customProduct->getLocalizedName($workspaceLocale);

        $item = new OfferItem([
            'offer_id' => $command->offerId,
            'custom_product_id' => $command->customProductId,
            'product_id' => null,
            'product_variant_id' => null,
            'name' => $translatedName,
            'quantity' => $quantity,
            'uom' => $uom,
            'unit_price' => $unitPrice,
            'discount' => $discount,
            'delivery_length' => $command->deliveryLength,
            'variant_attributes' => $variantAttributes,
            'price_net' => $priceNet,
            'discount_value' => $discountValue,
            'price_total_net' => $priceNet,
        ]);

        $this->offerItemRepository->save($item);

        // Recalculate offer totals
        $offer->calculateTotals();
        $this->offerRepository->save($offer);

        return $item;
    }
}
