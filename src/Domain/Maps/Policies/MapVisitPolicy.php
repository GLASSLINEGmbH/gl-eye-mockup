<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Policies;

use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Users\Entities\User;

/**
 * MapVisit authorization policy.
 *
 * Defines authorization rules for map visit actions.
 * Uses domain layer for permission checks.
 */
final class MapVisitPolicy
{
    public function __construct(
        private readonly PermissionResolverInterface $permissionResolver,
    ) {}

    /**
     * Can the user delete a visit?
     */
    public function delete(User $user, MapVisit $visit): bool
    {
        return $this->hasPermission($user, 'maps', 'delete');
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
