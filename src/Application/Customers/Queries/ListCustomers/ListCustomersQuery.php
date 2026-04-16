<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\ListCustomers;

use Src\Application\Bus\Query;

final readonly class ListCustomersQuery extends Query
{
    public function __construct(
        public ?int $workspaceId = null,
        public ?int $customerTypeId = null,
        public ?int $industryId = null,
        public ?string $status = null,
        public ?string $search = null,
        public bool $suggested = false,
        public int $perPage = 25,
        public int $page = 1,
        public string $sortField = 'created_at',
        public string $sortDirection = 'desc',
        public ?string $trashed = null,
        public ?string $mapColor = null,
        public ?int $countryId = null,
        public ?int $regionId = null,
        public ?int $restrictToUserId = null,
    ) {}
}
