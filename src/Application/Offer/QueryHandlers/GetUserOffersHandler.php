<?php

declare(strict_types=1);

namespace Src\Application\Offer\QueryHandlers;

use Illuminate\Support\Collection;
use Src\Application\Offer\Queries\GetUserOffersQuery;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class GetUserOffersHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(GetUserOffersQuery $query): Collection
    {
        $filters = [
            'user_id' => $query->userId,
        ];

        if ($query->workspaceId !== null) {
            $filters['workspace_id'] = $query->workspaceId;
        }

        if ($query->status !== null) {
            $filters['status'] = $query->status;
        }

        return $this->offerRepository->getAll($filters);
    }
}
