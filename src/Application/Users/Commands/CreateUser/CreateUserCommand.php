<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\CreateUser;

use Src\Application\Bus\Command;
use Src\Application\Users\Data\CreateUserData;

/**
 * Command to create a new user.
 */
final readonly class CreateUserCommand extends Command
{
    public function __construct(
        public CreateUserData $data,
    ) {}
}
