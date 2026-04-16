<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Contracts;

/**
 * Resolves user permissions considering the hierarchy:
 * 1. Individual User Permissions (highest priority)
 * 2. Department Permissions
 * 3. Role Permissions (lowest priority)
 */
interface PermissionResolverInterface
{
    /**
     * Check if user has permission for a resource and action.
     *
     * @param  int  $userId  User ID to check permissions for
     * @param  string  $resource  Resource name (e.g., 'Product', 'Customer')
     * @param  string  $action  Action name (e.g., 'view', 'create', 'update')
     * @return bool True if user has permission, false otherwise
     */
    public function resolve(int $userId, string $resource, string $action): bool;

    /**
     * Get all effective permissions for a user.
     *
     * @param  int  $userId  User ID
     * @return array<string, bool> [permission_key => granted] e.g., ['Product.create' => true]
     */
    public function getAllPermissionsForUser(int $userId): array;
}
