<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Offer\Commands\RemoveOfferItemCommand;
use Src\Domain\Offer\Repositories\OfferItemRepositoryInterface;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class RemoveOfferItemHandler
{
    public function __construct(
        private OfferItemRepositoryInterface $offerItemRepository,
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(RemoveOfferItemCommand $command): void
    {
        $item = $this->offerItemRepository->findById($command->itemId);
        if (! $item) {
            throw new \DomainException('Offer item not found');
        }

        $offerId = $item->offer_id;
        $this->offerItemRepository->delete($item);

        // Recalculate offer totals
        $offer = $this->offerRepository->findById($offerId);
        if ($offer) {
            $offer->calculateTotals();
            $this->offerRepository->save($offer);
        }
    }
}
