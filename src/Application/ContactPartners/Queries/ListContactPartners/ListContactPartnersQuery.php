<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Queries\ListContactPartners;

use Src\Application\Bus\Query;
use Src\Domain\Shared\ValueObjects\WorkspaceId;

/**
 * Query to list contact partners with pagination and filters.
 */
final readonly class ListContactPartnersQuery extends Query
{
    public function __construct(
        public WorkspaceId $workspaceId,
        public int $page = 1,
        public int $perPage = 25,
        public ?string $search = null,
        public ?string $sortBy = 'name',
        public string $sortDirection = 'asc',
    ) {}
}
