<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Services\PermissionService;
use Src\Domain\Authorization\Services\RoleService;

class UpdateOffersPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissionService = app(PermissionService::class);
        $roleService = app(RoleService::class);

        $this->command->info('Syncing new permissions to database...');
        $permissionService->syncPermissionsToDatabase();

        // Roles to update
        $rolesToUpdate = [
            'admin' => ['offers.*'],
            'sales_rep' => ['offers.view-any', 'offers.create', 'offers.update'],
        ];

        foreach ($rolesToUpdate as $roleName => $newPermissions) {
            $role = Role::where('name', match ($roleName) {
                'admin' => 'Admin',
                'sales_rep' => 'Sales Representative',
                default => $roleName
            })->first();

            if (! $role) {
                $this->command->warn("Role '{$roleName}' not found. Skipping.");

                continue;
            }

            $currentPermissions = $role->permissions->pluck('key')->toArray(); // Assuming 'key' or constructing key from resource.action
            // Since we don't have a direct 'key' on permission model easily accessible without joining, let's re-fetch or use logic.
            // Actually, RoleService::syncPermissions replaces ALL permissions. We must be careful.
            // But wait, the user said "bitte kein Migrate fresh".
            // If I use syncPermissions, I wipe existing custom permissions if any.
            // However, the task is to ADD permissions.

            // Let's use a safer approach: "Attach" specific permissions if likely missing.
            // But RoleService only has syncPermissions.
            // Let's look at AuthorizationSeeder logic: it syncs from config.
            // "Updated default roles (admin, sales_rep) to include offers.*" in config.
            // So if I run the logic that matches AuthorizationSeeder for THESE roles, it effectively resets them to Config defaults + offers.
            // Is that acceptable? "Ich muss sie in Rollen sehen und bearbeiten können" -> User might have edited roles.
            // If user edited 'Sales Representative', I shouldn't reset it.

            // BETTER APPROACH: Just attach the new permissions to the specific roles without touching others.

            $this->command->info("Adding offers permissions to {$role->name}...");

            // 1. Resolve keys to IDs for the NEW permissions
            $permissionIds = [];
            foreach ($newPermissions as $key) {
                if ($key === 'offers.*') {
                    $group = config('permissions.permissions.offers');
                    foreach (array_keys($group) as $action) {
                        $this->addPermissionToRole($role, 'offers', $action);
                    }
                } else {
                    [$resource, $action] = explode('.', $key);
                    $this->addPermissionToRole($role, $resource, $action);
                }
            }
        }

        $this->command->info('✅ Offers permissions updated successfully.');
    }

    protected function addPermissionToRole(Role $role, string $resource, string $action): void
    {
        $permission = \Src\Domain\Authorization\Entities\Permission::where('resource', $resource)
            ->where('action', $action)
            ->first();

        if ($permission) {
            // Check if already assigned
            $exists = $role->permissions()->where('id', $permission->id)->exists();
            if (! $exists) {
                // Manually attach to avoid wiping other perms via syncPermissions
                // Using DB or relation
                $role->permissions()->attach($permission->id, ['granted' => true, 'created_at' => now(), 'updated_at' => now()]);
                $this->command->info("  + Attached {$resource}.{$action}");
            } else {
                $this->command->info("  = Already has {$resource}.{$action}");
            }
        } else {
            $this->command->error("  ! Permission {$resource}.{$action} not found in DB.");
        }
    }
}
