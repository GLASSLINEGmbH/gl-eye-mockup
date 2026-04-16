<?php

declare(strict_types=1);

namespace Src\Application\Users\Queries\ListUsers;

use Src\Application\Bus\Query;

/**
 * Query to list users with pagination and filters.
 */
final readonly class ListUsersQuery extends Query
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function __construct(
        public int $page = 1,
        public int $perPage = 25,
        public array $filters = [],
        public ?string $search = null,
        public ?string $status = null,
        public ?string $role = null,
        public ?int $departmentId = null,
        public ?string $sortBy = 'name',
        public string $sortDirection = 'asc',
    ) {}
}
