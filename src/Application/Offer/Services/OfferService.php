<?php

declare(strict_types=1);

namespace Src\Application\Offer\Services;

use Illuminate\Support\Collection;
use Src\Application\Offer\CommandHandlers\AddOfferItemHandler;
use Src\Application\Offer\CommandHandlers\CreateOfferHandler;
use Src\Application\Offer\CommandHandlers\DeleteOfferHandler;
use Src\Application\Offer\CommandHandlers\RemoveOfferItemHandler;
use Src\Application\Offer\CommandHandlers\UpdateOfferHandler;
use Src\Application\Offer\CommandHandlers\UpdateOfferItemHandler;
use Src\Application\Offer\CommandHandlers\UpdateOfferStepHandler;
use Src\Application\Offer\Commands\AddOfferItemCommand;
use Src\Application\Offer\Commands\CreateOfferCommand;
use Src\Application\Offer\Commands\DeleteOfferCommand;
use Src\Application\Offer\Commands\RemoveOfferItemCommand;
use Src\Application\Offer\Commands\UpdateOfferCommand;
use Src\Application\Offer\Commands\UpdateOfferItemCommand;
use Src\Application\Offer\Commands\UpdateOfferStepCommand;
use Src\Application\Offer\Queries\GetAllOffersQuery;
use Src\Application\Offer\Queries\GetOfferDetailQuery;
use Src\Application\Offer\Queries\GetOfferTemplatesQuery;
use Src\Application\Offer\QueryHandlers\GetAllOffersHandler;
use Src\Application\Offer\QueryHandlers\GetOfferDetailHandler;
use Src\Application\Offer\QueryHandlers\GetOfferTemplatesHandler;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Entities\OfferItem;

class OfferService
{
    public function __construct(
        private readonly GetAllOffersHandler $getAllOffersHandler,
        private readonly GetOfferDetailHandler $getOfferDetailHandler,
        private readonly GetOfferTemplatesHandler $getOfferTemplatesHandler,
        private readonly CreateOfferHandler $createOfferHandler,
        private readonly UpdateOfferHandler $updateOfferHandler,
        private readonly DeleteOfferHandler $deleteOfferHandler,
        private readonly AddOfferItemHandler $addOfferItemHandler,
        private readonly UpdateOfferItemHandler $updateOfferItemHandler,
        private readonly RemoveOfferItemHandler $removeOfferItemHandler,
        private readonly UpdateOfferStepHandler $updateOfferStepHandler,
    ) {}

    /**
     * Get all offers with optional filtering
     */
    public function getAllOffers(
        ?int $workspaceId = null,
        ?int $customerId = null,
        ?string $status = null,
        ?int $userId = null
    ): Collection {
        return $this->getAllOffersHandler->handle(
            new GetAllOffersQuery($workspaceId, $customerId, $status, $userId)
        );
    }

    /**
     * Get offer details with items
     */
    public function getOfferDetail(int $offerId): ?Offer
    {
        return $this->getOfferDetailHandler->handle(
            new GetOfferDetailQuery($offerId)
        );
    }

    /**
     * Get available templates
     */
    public function getTemplates(?string $locale = null, bool $activeOnly = true): Collection
    {
        return $this->getOfferTemplatesHandler->handle(
            new GetOfferTemplatesQuery($locale, $activeOnly)
        );
    }

    /**
     * Create a new offer
     */
    public function createOffer(
        int $workspaceId,
        int $userId,
        ?int $countryId = null,
        ?int $currencyId = null,
        ?int $customerId = null,
        ?int $priceListId = null,
        ?string $title = null,
        float $vatRate = 0.0,
        array $items = [],
        ?array $contactPartnerIds = null
    ): Offer {
        $offer = $this->createOfferHandler->handle(
            new CreateOfferCommand(
                $workspaceId,
                $userId,
                $countryId,
                $currencyId,
                $customerId,
                $priceListId,
                $title,
                $vatRate,
                $contactPartnerIds
            )
        );

        foreach ($items as $item) {
            $this->addOfferItemHandler->handle(
                new AddOfferItemCommand(
                    $offer->id,
                    (int) $item['product_variant_id'],
                    (float) $item['quantity'],
                    $item['name'] ?? null,
                    $item['uom'] ?? null,
                    isset($item['discount']) ? (float) $item['discount'] : null,
                )
            );
        }

        return $offer;
    }

    /**
     * Update offer details
     */
    public function updateOffer(
        int $offerId,
        ?int $customerId = null,
        ?int $countryId = null,
        ?int $currencyId = null,
        ?int $priceListId = null,
        ?int $systemId = null,
        ?string $title = null,
        ?float $vatRate = null,
        ?float $globalDiscount = null,
        ?string $notes = null,
        ?string $validUntil = null,
        ?array $contactPartnerIds = null,
        ?int $paymentTermTypeId = null,
        ?int $deliveryTermTypeId = null,
        ?int $shippingMethodTypeId = null,

        ?int $currentStep = null,
    ): Offer {
        return $this->updateOfferHandler->handle(
            new UpdateOfferCommand(
                $offerId,
                $customerId,
                $countryId,
                $currencyId,
                $priceListId,
                $systemId,
                $title,
                $vatRate,
                $globalDiscount,
                $notes,
                $validUntil,
                $contactPartnerIds,
                $paymentTermTypeId,
                $deliveryTermTypeId,
                $shippingMethodTypeId,
                $currentStep
            )
        );
    }

    /**
     * Delete an offer
     */
    public function deleteOffer(int $offerId): void
    {
        $this->deleteOfferHandler->handle(
            new DeleteOfferCommand($offerId)
        );
    }

    /**
     * Add item to offer
     */
    public function addItem(
        int $offerId,
        int $productVariantId,
        float $quantity,
        ?string $name = null,
        ?string $uom = null,
        ?float $discount = null,
        ?string $deliveryLength = null,
        ?array $variantAttributes = null
    ): OfferItem {
        return $this->addOfferItemHandler->handle(
            new AddOfferItemCommand(
                $offerId,
                $productVariantId,
                $quantity,
                $name,
                $uom,
                $discount,
                $deliveryLength,
                $variantAttributes
            )
        );
    }

    /**
     * Update offer item
     */
    public function updateItem(
        int $itemId,
        ?float $quantity = null,
        ?float $discount = null
    ): OfferItem {
        return $this->updateOfferItemHandler->handle(
            new UpdateOfferItemCommand($itemId, $quantity, $discount)
        );
    }

    /**
     * Remove item from offer
     */
    public function removeItem(int $itemId): void
    {
        $this->removeOfferItemHandler->handle(
            new RemoveOfferItemCommand($itemId)
        );
    }

    /**
     * Update workflow step
     */
    public function updateStep(int $offerId, int $step): Offer
    {
        return $this->updateOfferStepHandler->handle(
            new UpdateOfferStepCommand($offerId, $step)
        );
    }
}
