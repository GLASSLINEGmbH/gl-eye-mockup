<?php

declare(strict_types=1);

namespace Src\Application\Offer\Queries;

use Src\Application\Bus\Query;

final readonly class GetAllOffersQuery extends Query
{
    public function __construct(
        public ?int $workspaceId = null,
        public ?int $customerId = null,
        public ?string $status = null,
        public ?int $userId = null,
        public ?string $number = null,
        public ?string $salesStage = null,
        public ?string $sort = null,
        public int $perPage = 25,
    ) {}
}
