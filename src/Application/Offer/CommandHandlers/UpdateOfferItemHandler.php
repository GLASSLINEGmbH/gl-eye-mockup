<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Offer\Commands\UpdateOfferItemCommand;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Offer\Repositories\OfferItemRepositoryInterface;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class UpdateOfferItemHandler
{
    public function __construct(
        private OfferItemRepositoryInterface $offerItemRepository,
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(UpdateOfferItemCommand $command): OfferItem
    {
        $item = $this->offerItemRepository->findById($command->itemId);
        if (! $item) {
            throw new \DomainException('Offer item not found');
        }

        if ($command->quantity !== null) {
            $item->updateQuantity($command->quantity);
        }

        if ($command->discount !== null) {
            $item->updateDiscount($command->discount);
        }

        $this->offerItemRepository->save($item);

        // Recalculate offer totals
        $offer = $this->offerRepository->findById($item->offer_id);
        if ($offer) {
            $offer->calculateTotals();
            $this->offerRepository->save($offer);
        }

        return $item;
    }
}
