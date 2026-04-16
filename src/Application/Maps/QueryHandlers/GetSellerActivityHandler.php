<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Src\Application\Maps\Queries\GetSellerActivityQuery;
use Src\Domain\Maps\Repositories\MapAnalyticsRepositoryInterface;

final readonly class GetSellerActivityHandler
{
    public function __construct(
        private MapAnalyticsRepositoryInterface $analyticsRepository
    ) {}

    public function handle(GetSellerActivityQuery $query): array
    {
        return $this->analyticsRepository->getSellerActivity(
            workspaceId: $query->workspaceId->value(),
            userId: $query->userId,
            page: $query->page,
            perPage: $query->perPage,
            dateRange: $query->dateRange
        );
    }
}
