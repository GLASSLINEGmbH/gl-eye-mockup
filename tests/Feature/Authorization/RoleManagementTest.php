<?php

namespace Tests\Feature\Authorization;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Authorization\Entities\Permission;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed permissions from config (simplified for test)
        Permission::create(['resource' => 'roles', 'action' => 'view-any', 'description' => 'View Roles']);
        Permission::create(['resource' => 'roles', 'action' => 'create', 'description' => 'Create Roles']);
        Permission::create(['resource' => 'roles', 'action' => 'update', 'description' => 'Update Roles']);
        Permission::create(['resource' => 'roles', 'action' => 'delete', 'description' => 'Delete Roles']);
        Permission::create(['resource' => 'users', 'action' => 'create', 'description' => 'Create Users']);
    }

    public function test_can_view_roles_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Grant permission to view roles by assigning a role or direct assignment
        // Since we don't have a direct helper yet, we can use the service or DB directly.
        // Let's create a Super Admin role for simplicity in this test scope or just assign permission directly.

        $role = Role::create(['name' => 'Admin', 'is_system' => true]);
        // Assign roles.view-any permission to this role
        $perm = Permission::where('resource', 'roles')->where('action', 'view-any')->first();

        \Illuminate\Support\Facades\DB::table('permission_assignments')->insert([
            'permission_id' => $perm->id,
            'assignable_type' => 'role',
            'assignable_id' => $role->id,
            'granted' => true,
        ]);

        $user->roles()->attach($role);

        $response = $this->get(route('roles.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Authorization/RoleManager'));
    }

    public function test_can_create_role_with_permissions()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Grant Create Role permission
        $perm = Permission::where('resource', 'roles')->where('action', 'create')->first();
        // Just assign to user directly for test speed (requires our resolver to handle user assignments, which it does)
        \Illuminate\Support\Facades\DB::table('permission_assignments')->insert([
            'permission_id' => $perm->id,
            'assignable_type' => 'user',
            'assignable_id' => $user->id,
            'granted' => true,
        ]);

        $response = $this->post(route('roles.store'), [
            'name' => 'Editor',
            'description' => 'Can create users',
            'permissions' => ['users.create'],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('roles', ['name' => 'Editor']);

        $role = Role::where('name', 'Editor')->first();
        // Check permission assignment
        $this->assertTrue(
            \Illuminate\Support\Facades\DB::table('permission_assignments')
                ->where('assignable_type', 'role')
                ->where('assignable_id', $role->id)
                ->where('permission_id', Permission::where('resource', 'users')->where('action', 'create')->first()->id)
                ->exists()
        );
    }
}
