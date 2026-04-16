<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\DeleteUser;

use Src\Application\Bus\CommandHandler;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

/**
 * Handler for DeleteUserCommand.
 *
 * Permanently deletes a user from the system.
 */
final readonly class DeleteUserHandler implements CommandHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(DeleteUserCommand $command): void
    {
        $this->userRepository->delete($command->userId);
    }
}
