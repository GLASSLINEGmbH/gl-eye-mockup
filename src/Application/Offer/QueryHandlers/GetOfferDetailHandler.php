<?php

declare(strict_types=1);

namespace Src\Application\Offer\QueryHandlers;

use Src\Application\Offer\Queries\GetOfferDetailQuery;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class GetOfferDetailHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(GetOfferDetailQuery $query): ?Offer
    {
        return $this->offerRepository->findById($query->offerId);
    }
}
