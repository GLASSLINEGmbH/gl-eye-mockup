<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Offer\Commands\DeleteOfferCommand;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class DeleteOfferHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(DeleteOfferCommand $command): void
    {
        $offer = $this->offerRepository->findById($command->offerId);
        if (! $offer) {
            throw new \DomainException('Offer not found');
        }

        if (! $offer->canBeEdited()) {
            throw new \DomainException('Cannot delete offer in current status');
        }

        $this->offerRepository->delete($offer);
    }
}
