<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\UpdateUser;

use Src\Application\Bus\CommandHandler;
use Src\Domain\Shared\ValueObjects\DepartmentId;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Exceptions\UserAlreadyExistsException;
use Src\Domain\Users\Exceptions\UserNotFoundException;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Domain\Users\ValueObjects\UserEmail;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * Handler for UpdateUserCommand.
 *
 * Updates an existing user with the provided data.
 * Only updates fields that are provided (non-null).
 */
final readonly class UpdateUserHandler implements CommandHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(UpdateUserCommand $command): User
    {
        $data = $command->data;
        $userId = new UserId($data->userId);

        // Fetch existing user
        $user = $this->userRepository->findById($userId);

        if ($user === null) {
            throw new UserNotFoundException($userId);
        }

        // Apply updates
        $this->applyUpdates($user, $data);

        // Persist changes
        $this->userRepository->save($user);

        // Sync roles if provided
        if ($data->hasRoleChanges() && $data->roles !== null) {
            $roleIds = \Src\Domain\Authorization\Entities\Role::whereIn('name', $data->roles)
                ->pluck('id')
                ->toArray();
            $user->roles()->sync($roleIds);
        }

        // Sync workspace assignments if provided
        if ($data->hasWorkspaceChanges() && $data->workspaceIds !== null) {
            $workspaceIds = array_map(
                static fn (int $id) => new WorkspaceId($id),
                $data->workspaceIds
            );
            $this->userRepository->syncWorkspaces($userId, $workspaceIds);
        }

        // Update department if provided
        if ($data->departmentId !== null) {
            $this->userRepository->setDepartment($userId, new DepartmentId($data->departmentId));
        }

        // Sync territories if provided
        if ($data->territories !== null) {
            $user->territories()->sync($data->territories);
        }

        return $user;
    }

    private function applyUpdates(User $user, \Src\Application\Users\Data\UpdateUserData $data): void
    {
        // Update name if provided
        if ($data->hasNameChanges()) {
            if ($data->name !== null) {
                $user->name = $data->name;
            }
            if ($data->lastName !== null) {
                $user->last_name = $data->lastName;
            }
        }

        // Update email if provided
        if ($data->email !== null) {
            $newEmail = new UserEmail($data->email);

            // Check for duplicate email (excluding current user)
            if (
                $newEmail->value() !== $user->email
                && $this->userRepository->emailExists($newEmail, new UserId($user->id))
            ) {
                throw new UserAlreadyExistsException($newEmail);
            }

            $user->email = $newEmail->value();
        }

        // Update position if provided
        if ($data->position !== null) {
            $user->position = $data->position;
        }

        // Update language if provided
        if ($data->locale !== null) {
            $user->lang = $data->locale;
        }

        // Update sales representative flag if provided

        // Update notification settings if provided
        if ($data->receiveNotifications !== null) {
            $user->receive_notifications = $data->receiveNotifications;
        }

        // Update Access to Leads if provided

        // Update last profile update timestamp
        $user->last_profile_update_at = now();
    }
}
