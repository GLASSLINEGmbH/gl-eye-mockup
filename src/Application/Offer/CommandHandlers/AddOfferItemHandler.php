<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\Offer\Commands\AddOfferItemCommand;
use Src\Application\Pricing\Services\PricingService;
use Src\Domain\Catalog\Repositories\ProductVariantRepositoryInterface;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Offer\Repositories\OfferItemRepositoryInterface;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class AddOfferItemHandler implements CommandHandler
{
    public function __construct(
        private OfferItemRepositoryInterface $offerItemRepository,
        private OfferRepositoryInterface $offerRepository,
        private ProductVariantRepositoryInterface $productVariantRepository,
        private PricingService $pricingService,
    ) {}

    public function handle(AddOfferItemCommand $command): OfferItem
    {
        $offer = $this->offerRepository->findById($command->offerId);
        if (! $offer) {
            throw new \DomainException('Offer not found');
        }

        $variant = $this->productVariantRepository->findById($command->productVariantId);
        if (! $variant) {
            throw new \DomainException('Product variant not found');
        }

        // Get price from PricingService
        $workspaceId = $offer->workspace_id;
        $prices = $this->pricingService->getPricesForVariants(
            [$command->productVariantId],
            $workspaceId
        );

        $price = $prices->get($command->productVariantId);
        $unitPrice = $price ? (float) $price->amount : 0.0;

        // Calculate pricing based on UOM
        $quantity = $command->quantity;
        $discount = $command->discount ?? 0.0;
        $uom = $command->uom ?? $variant->uom?->code;

        // Calculate base total based on UOM
        // For meter-based UOM: price * (delivery_length_in_mm / 1000) * quantity
        // For piece-based UOM: price * quantity
        if (in_array(strtolower($uom ?? ''), ['lfdm', 'm', 'meter'])) {
            // Extract delivery length in mm
            $deliveryLengthMm = 0;
            if ($command->deliveryLength) {
                $deliveryLengthMm = $this->parseDeliveryLength((string) $command->deliveryLength);
            } elseif ($variant->length) {
                $deliveryLengthMm = (float) $variant->length;
            }

            // Convert mm to meters and calculate total meters
            $totalMeters = ($deliveryLengthMm / 1000) * $quantity;
            $baseTotal = $unitPrice * $totalMeters;
        } else {
            // For pieces (Stk)
            $baseTotal = $unitPrice * $quantity;
        }

        $discountValue = $baseTotal * ($discount / 100);
        $priceNet = $baseTotal - $discountValue;

        // Get translated name based on workspace locale
        $workspaceLocale = $offer->workspace?->country?->getLocale() ?? 'de';
        $translatedName = $command->name ?? $variant->getLocalizedName($workspaceLocale);

        $item = new OfferItem([
            'offer_id' => $command->offerId,
            'product_id' => $variant->product_id,
            'product_variant_id' => $command->productVariantId,
            'name' => $translatedName,
            'quantity' => $quantity,
            'uom' => $command->uom ?? $variant->uom?->code,
            'unit_price' => $unitPrice,
            'discount' => $discount,
            'delivery_length' => $command->deliveryLength,
            'variant_attributes' => $command->variantAttributes ?? [],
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

    /**
     * Parse delivery length handling European number formatting.
     * Examples: "3.000 mm" -> 3000, "3000" -> 3000, "3.5" -> 3.5
     */
    private function parseDeliveryLength(string $value): float
    {
        // Remove units and whitespace
        $cleaned = preg_replace('/\s*(mm|m)\s*$/i', '', trim($value));

        // Check if this looks like European formatting (X.XXX where dots separate thousands)
        // If there's a dot followed by exactly 3 digits at the end, it's a thousands separator
        if (preg_match('/^(\d{1,3}(?:\.\d{3})+)$/', $cleaned)) {
            // Remove dots (thousands separators): "3.000" -> "3000"
            return (float) str_replace('.', '', $cleaned);
        }

        // Otherwise treat as normal decimal: "3.5" -> 3.5
        return (float) $cleaned;
    }
}
