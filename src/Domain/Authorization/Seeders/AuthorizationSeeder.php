<?php

namespace Src\Domain\Authorization\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Authorization\Services\PermissionService;
use Src\Domain\Authorization\Services\RoleService;

class AuthorizationSeeder extends Seeder
{
    public function run(): void
    {
        $permissionService = app(PermissionService::class);
        $roleService = app(RoleService::class);

        // 1. Sync Permissions
        $this->command->info('Syncing permissions...');
        $permissionService->syncPermissionsToDatabase();

        // 2. Create Default Roles
        $this->command->info('Creating default roles...');
        $rolesConfig = config('permissions.roles', []);

        foreach ($rolesConfig as $key => $config) {
            // Check if role exists by name to avoid duplicates or errors if unique constraint
            // Ideally we'd key by 'key' but Role doesn't have a key, just name.
            // We'll search by name.
            $role = \Src\Domain\Authorization\Entities\Role::firstOrCreate(
                ['name' => $config['name']],
                [
                    'description' => $config['description'] ?? null,
                    'is_system' => $config['is_system'] ?? false,
                ]
            );

            // Sync permissions for role
            $roleService->syncPermissions($role, $config['permissions'] ?? []);

            $this->command->info("Synced role: {$role->name}");
        }
    }
}
