<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\UpdateUser;

use Src\Application\Bus\Command;
use Src\Application\Users\Data\UpdateUserData;

/**
 * Command to update an existing user.
 */
final readonly class UpdateUserCommand extends Command
{
    public function __construct(
        public UpdateUserData $data,
    ) {}
}
