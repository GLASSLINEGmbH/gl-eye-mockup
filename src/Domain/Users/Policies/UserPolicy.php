<?php

declare(strict_types=1);

namespace Src\Domain\Users\Policies;

use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

/**
 * User authorization policy.
 *
 * Defines authorization rules for user-related actions.
 * Uses domain layer for permission checks.
 */
final class UserPolicy
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly \Src\Domain\Authorization\Contracts\PermissionResolverInterface $permissionResolver,
    ) {}

    /**
     * Can the user view the list of all users?
     */
    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, 'users', 'view-any');
    }

    /**
     * Can the user view a specific user's profile?
     * Users can always view their own profile.
     */
    public function view(User $user, User $targetUser): bool
    {
        // Users can always view their own profile
        if ($user->id === $targetUser->id) {
            return true;
        }

        return $this->hasPermission($user, 'users', 'view');
    }

    /**
     * Can the user create new users (invite)?
     */
    public function create(User $user): bool
    {
        return $this->hasPermission($user, 'users', 'create')
            || $this->hasPermission($user, 'users', 'invite');
    }

    /**
     * Can the user update another user's profile?
     * Users can always update their own profile.
     */
    public function update(User $user, User $targetUser): bool
    {
        // Users can always update their own profile
        if ($user->id === $targetUser->id) {
            return true;
        }

        return $this->hasPermission($user, 'users', 'update');
    }

    /**
     * Can the user delete/deactivate another user?
     */
    public function delete(User $user, User $targetUser): bool
    {
        // Users cannot delete themselves
        if ($user->id === $targetUser->id) {
            return false;
        }

        return $this->hasPermission($user, 'users', 'delete');
    }

    /**
     * Can the user restore a deactivated user?
     */
    public function restore(User $user, User $targetUser): bool
    {
        return $this->hasPermission($user, 'users', 'restore');
    }

    /**
     * Check if user has a specific permission via resolver.
     */
    private function hasPermission(User $user, string $resource, string $action): bool
    {
        // First check for super-admin wildcard
        if ($this->permissionResolver->resolve($user->id, '*', '*')) {
            return true;
        }

        return $this->permissionResolver->resolve($user->id, $resource, $action);
    }
}
