<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\RestoreUser;

use Src\Application\Bus\Command;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * Command to restore a deactivated user.
 */
final readonly class RestoreUserCommand extends Command
{
    public function __construct(
        public UserId $userId,
    ) {}
}
