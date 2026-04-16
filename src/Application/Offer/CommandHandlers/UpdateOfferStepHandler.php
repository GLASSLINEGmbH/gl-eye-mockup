<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Offer\Commands\UpdateOfferStepCommand;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class UpdateOfferStepHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(UpdateOfferStepCommand $command): Offer
    {
        $offer = $this->offerRepository->findById($command->offerId);
        if (! $offer) {
            throw new \DomainException('Offer not found');
        }

        $offer->moveToStep($command->step);
        $this->offerRepository->save($offer);

        return $offer;
    }
}
