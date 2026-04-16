<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\DeactivateUser;

use Src\Application\Bus\Command;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * Command to deactivate a user.
 */
final readonly class DeactivateUserCommand extends Command
{
    public function __construct(
        public UserId $userId,
    ) {}
}
