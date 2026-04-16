<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Policies;

use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Users\Entities\User;

final class OfferPolicy
{
    public function __construct(
        private readonly \Src\Domain\Authorization\Contracts\PermissionResolverInterface $permissionResolver,
    ) {}

    /**
     * Determine if the user can view any offers.
     */
    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, 'orders', 'view-any');
    }

    /**
     * Determine if the user can view the offer.
     */
    public function view(User $user, Offer $offer): bool
    {
        if (! $this->hasPermission($user, 'orders', 'view-any')) {
            return false;
        }

        // Must belong to an accessible workspace
        if (! $user->hasWorkspaceAccess((int) $offer->workspace_id)) {
            return false;
        }

        // Allow if user has global view permission
        if ($this->hasPermission($user, 'offers', 'view-all')) {
            return true;
        }

        // Otherwise, must be owner
        return (int) $user->id === (int) $offer->user_id;
    }

    /**
     * Determine if the user can create offers.
     */
    public function create(User $user): bool
    {
        return $this->hasPermission($user, 'orders', 'create');
    }

    /**
     * Determine if the user can update the offer.
     */
    public function update(User $user, Offer $offer): bool
    {
        if (! $this->hasPermission($user, 'orders', 'update')) {
            return false;
        }

        // Must belong to an accessible workspace
        if (! $user->hasWorkspaceAccess((int) $offer->workspace_id)) {
            return false;
        }

        // Allow if user has global update permission
        if ($this->hasPermission($user, 'offers', 'manage-all')) {
            return true;
        }

        // Otherwise, must be owner
        return (int) $user->id === (int) $offer->user_id;

        return true;
    }

    /**
     * Determine if the user can delete the offer.
     */
    public function delete(User $user, Offer $offer): bool
    {
        if (! $this->hasPermission($user, 'orders', 'update')) {
            return false;
        }

        // Must belong to an accessible workspace
        if (! $user->hasWorkspaceAccess((int) $offer->workspace_id)) {
            return false;
        }

        // Allow if user has global delete permission (reusing manage-all for now)
        if ($this->hasPermission($user, 'offers', 'manage-all')) {
            return true;
        }

        // Otherwise, must be owner
        return (int) $user->id === (int) $offer->user_id;

        return true;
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
