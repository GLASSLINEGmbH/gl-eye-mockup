<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SalesTeamLeaderRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating Sales Team Leader role...');

        // First, ensure all permissions are synced to database
        $permissionService = app(\Src\Domain\Authorization\Services\PermissionService::class);
        $permissionService->syncPermissionsToDatabase();

        // Create the role
        $roleConfig = config('permissions.roles.sales_team_leader');

        $role = \Src\Domain\Authorization\Entities\Role::firstOrCreate(
            ['name' => $roleConfig['name']],
            [
                'description' => $roleConfig['description'],
                'is_system' => $roleConfig['is_system'],
            ]
        );

        $this->command->info("Role '{$role->name}' created/found.");

        // Assign permissions
        $permissionKeys = $roleConfig['permissions'];

        foreach ($permissionKeys as $key) {
            if (str_ends_with($key, '.*')) {
                // Wildcard - get all permissions for this resource
                $resource = str_replace('.*', '', $key);
                $group = config("permissions.permissions.{$resource}");

                if ($group) {
                    foreach (array_keys($group) as $action) {
                        $this->addPermissionToRole($role, $resource, $action);
                    }
                }
            } else {
                [$resource, $action] = explode('.', $key);
                $this->addPermissionToRole($role, $resource, $action);
            }
        }

        $this->command->info('✅ Sales Team Leader role created successfully!');
    }

    protected function addPermissionToRole(\Src\Domain\Authorization\Entities\Role $role, string $resource, string $action): void
    {
        $permission = \Src\Domain\Authorization\Entities\Permission::where('resource', $resource)
            ->where('action', $action)
            ->first();

        if ($permission) {
            // Check if already assigned using PermissionAssignment
            $exists = \Src\Domain\Authorization\Entities\PermissionAssignment::where('permission_id', $permission->id)
                ->where('assignable_type', 'role')
                ->where('assignable_id', $role->id)
                ->exists();

            if (! $exists) {
                \Src\Domain\Authorization\Entities\PermissionAssignment::create([
                    'permission_id' => $permission->id,
                    'assignable_type' => 'role',
                    'assignable_id' => $role->id,
                    'granted' => true,
                ]);
                $this->command->info("  + Attached {$resource}.{$action}");
            } else {
                $this->command->info("  = Already has {$resource}.{$action}");
            }
        } else {
            $this->command->error("  ! Permission {$resource}.{$action} not found in DB.");
        }
    }
}
