<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\DeactivateUser;

use Src\Application\Bus\CommandHandler;
use Src\Domain\Users\Enums\UserStatus;
use Src\Domain\Users\Exceptions\UserNotFoundException;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

/**
 * Handler for DeactivateUserCommand.
 *
 * Deactivates a user by setting their status to inactive.
 */
final readonly class DeactivateUserHandler implements CommandHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(DeactivateUserCommand $command): void
    {
        $user = $this->userRepository->findById($command->userId);

        if ($user === null) {
            throw new UserNotFoundException($command->userId);
        }

        $user->status = UserStatus::Inactive;
        $this->userRepository->save($user);
    }
}
