<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Policies;

use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\Users\Entities\User;

/**
 * ContactPartner authorization policy.
 *
 * Defines authorization rules for contact partner-related actions.
 */
final class ContactPartnerPolicy
{
    public function __construct(
        private readonly \Src\Domain\Authorization\Contracts\PermissionResolverInterface $permissionResolver,
    ) {}

    /**
     * Can the user view the list of all contact partners?
     */
    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, 'contact-partners', 'view-any');
    }

    /**
     * Can the user view a specific contact partner?
     */
    public function view(User $user, ContactPartner $contactPartner): bool
    {
        return $this->hasPermission($user, 'contact-partners', 'view');
    }

    /**
     * Can the user create new contact partners?
     */
    public function create(User $user): bool
    {
        return $this->hasPermission($user, 'contact-partners', 'create');
    }

    /**
     * Can the user update a contact partner?
     */
    public function update(User $user, ContactPartner $contactPartner): bool
    {
        return $this->hasPermission($user, 'contact-partners', 'update');
    }

    /**
     * Can the user delete a contact partner?
     */
    public function delete(User $user, ContactPartner $contactPartner): bool
    {
        return $this->hasPermission($user, 'contact-partners', 'delete');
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
