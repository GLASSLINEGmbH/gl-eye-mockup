<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Services;

use Src\Domain\Authorization\Entities\Permission;

class PermissionService
{
    /**
     * Get all available permissions from config.
     *
     * @return array<string, array<string, string>>
     */
    public function getGroupedPermissions(): array
    {
        return config('permissions.permissions', []);
    }

    /**
     * Get all permission keys as a flat list.
     *
     * @return array<string>
     */
    public function getAllPermissionKeys(): array
    {
        $grouped = $this->getGroupedPermissions();
        $keys = [];

        foreach ($grouped as $group => $permissions) {
            foreach ($permissions as $action => $label) {
                // Key format: "resource.action" (e.g., "users.create")
                $keys[] = "{$group}.{$action}";
            }
        }

        return $keys;
    }

    /**
     * Sync permissions from config to database.
     * This ensures all permissions in config exist in DB for foreign keys.
     */
    public function syncPermissionsToDatabase(): void
    {
        // Always ensure a global wildcard permission exists
        Permission::firstOrCreate(
            ['resource' => '*', 'action' => '*'],
            ['description' => 'Full System Access']
        );

        $grouped = $this->getGroupedPermissions();

        foreach ($grouped as $group => $permissions) {
            foreach ($permissions as $action => $label) {
                Permission::firstOrCreate(
                    ['resource' => $group, 'action' => $action],
                    ['description' => $label]
                );
            }
        }
    }
}
