<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\RestoreUser;

use Src\Application\Bus\CommandHandler;
use Src\Domain\Users\Enums\UserStatus;
use Src\Domain\Users\Exceptions\UserNotFoundException;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

/**
 * Handler for RestoreUserCommand.
 *
 * Restores a deactivated user by setting their status to active.
 */
final readonly class RestoreUserHandler implements CommandHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(RestoreUserCommand $command): void
    {
        $user = $this->userRepository->findById($command->userId);

        if ($user === null) {
            throw new UserNotFoundException($command->userId);
        }

        $user->status = UserStatus::Active;
        $this->userRepository->save($user);
    }
}
