<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\DeleteUser;

use Src\Application\Bus\Command;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * Command to permanently delete a user.
 */
final readonly class DeleteUserCommand extends Command
{
    public function __construct(
        public UserId $userId,
    ) {}
}
