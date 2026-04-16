<?php

declare(strict_types=1);

namespace Src\Application\Users\Data;

/**
 * Data transfer object for paginated user list results.
 */
final readonly class UserListDTO
{
    /**
     * @param  array<UserDTO>  $users
     * @param  array  $metadata  Additional metadata (stats, dropdown options, etc.)
     */
    public function __construct(
        public array $users,
        public int $total,
        public int $perPage,
        public int $currentPage,
        public int $lastPage,
        public array $metadata = [],
    ) {}
}
