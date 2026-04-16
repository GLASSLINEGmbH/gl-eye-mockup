<?php

declare(strict_types=1);

namespace Src\Application\Offer\Queries;

final readonly class GetUserOffersQuery
{
    public function __construct(
        public int $userId,
        public ?int $workspaceId = null,
        public ?string $status = null,
    ) {}
}
