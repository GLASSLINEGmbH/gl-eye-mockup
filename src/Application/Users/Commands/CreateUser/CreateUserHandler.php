<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\CreateUser;

use Src\Application\Bus\CommandHandler;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Enums\UserStatus;
use Src\Domain\Users\Exceptions\UserAlreadyExistsException;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Domain\Users\ValueObjects\UserEmail;
use Src\Domain\Users\ValueObjects\UserPasswordHash;

/**
 * Handler for CreateUserCommand.
 *
 * Creates a new user with the provided data.
 */
final readonly class CreateUserHandler implements CommandHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(CreateUserCommand $command): User
    {
        $data = $command->data;

        // Check for duplicate email
        $email = new UserEmail($data->email);

        if ($this->userRepository->emailExists($email)) {
            throw new UserAlreadyExistsException($email);
        }

        // Create user entity
        $user = new User;
        $user->name = $data->name;
        $user->last_name = $data->lastName;
        $user->email = $email->value();
        $user->password = UserPasswordHash::fromPlainText($data->password)->hash();
        $user->lang = $data->locale;
        // If it's an invitation flow (random password), set status to Pending
        $user->status = $data->status ?? UserStatus::Active;
        $user->position = $data->position;
        $user->receive_notifications = $data->receiveNotifications;
        $user->receive_notifications = $data->receiveNotifications;
        $user->department_id = $data->departmentId; // Persist user
        $this->userRepository->save($user);

        // Sync roles
        if (! empty($data->roles)) {
            $roleIds = \Src\Domain\Authorization\Entities\Role::whereIn('name', $data->roles)
                ->pluck('id')
                ->toArray();
            $user->roles()->sync($roleIds);
        }

        // Sync workspace assignments
        if (! empty($data->workspaceIds)) {
            $workspaceIds = array_map(
                static fn (int $id) => new WorkspaceId($id),
                $data->workspaceIds
            );
            $this->userRepository->syncWorkspaces(
                new \Src\Domain\Users\ValueObjects\UserId($user->id),
                $workspaceIds
            );

            // Set first workspace as active
            $this->userRepository->setActiveWorkspace(
                new \Src\Domain\Users\ValueObjects\UserId($user->id),
                new WorkspaceId($data->workspaceIds[0])
            );
        }

        return $user;
    }
}
