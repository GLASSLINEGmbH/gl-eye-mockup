<?php

declare(strict_types=1);

namespace Src\Application\Leads\Queries;

use Src\Application\Bus\Query;

final readonly class ListLeadsQuery extends Query
{
    public function __construct(
        public int $workspaceId,
        public ?string $search = null,
        public ?string $sort = 'created_at',
        public ?string $direction = 'desc',
        public int $perPage = 15,
        public array|string|null $status = null,
        public array|int|null $assignedToUserId = null,
        public array|string|null $priority = null,
        public array|string|null $country = null,
        public array|string|null $state = null,
        public array|string|null $region = null,
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public bool $showAllWorkspaces = false,
    ) {}
}
