<?php

declare(strict_types=1);

namespace Src\Application\Users\Queries\GetUser;

use Src\Application\Bus\Query;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * Query to get a single user by ID.
 */
final readonly class GetUserQuery extends Query
{
    public function __construct(
        public UserId $userId,
    ) {}
}
