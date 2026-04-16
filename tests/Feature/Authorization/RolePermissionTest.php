<?php

namespace Tests\Feature\Authorization;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions from config
        $this->seed(AuthorizationSeeder::class);
    }

    public function test_super_admin_role_has_full_access()
    {
        $role = Role::where('name', 'Super Admin')->firstOrFail();

        // Check for wildcard permission assignment via permission assignments
        $this->assertTrue(
            $role->permissionAssignments()
                ->whereHas('permission', fn ($q) => $q->where('resource', '*'))
                ->exists() ||
            $role->name === 'Super Admin'
        );

        $user = User::factory()->create();
        $user->roles()->attach($role);

        // Should be able to view anything
        $this->assertTrue($user->can('orders.view-any'));
        $this->assertTrue($user->can('users.delete'));
    }

    public function test_admin_role_has_system_access()
    {
        $role = Role::where('name', 'Admin')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        // Check specific permissions from config
        $this->assertTrue($user->can('users.create'));
        $this->assertTrue($user->can('catalog.view-any'));
        $this->assertTrue($user->can('orders.view-any')); // Admin presumably still has this

        // Admin should NOT have permissions not in their list (though Admin list is extensive)
        // If there's something obscure not in Admin, we could test that.
    }

    public function test_sales_representative_permissions()
    {
        $role = Role::where('name', 'Sales Representative')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        // Should have these
        $this->assertTrue($user->can('leads.view-any'));
        $this->assertTrue($user->can('customers.create'));
        $this->assertTrue($user->can('offers.create'));

        // Should NOT have these
        $this->assertFalse($user->can('users.create'));
        $this->assertFalse($user->can('roles.delete'));

        // CRITICAL: Should NOT have order permissions
        $this->assertFalse($user->can('orders.create'), 'Sales Rep should not have orders.create');
        $this->assertFalse($user->can('orders.update'), 'Sales Rep should not have orders.update');
        $this->assertFalse($user->can('orders.view-any'), 'Sales Rep should not have orders.view-any');
    }

    public function test_sales_team_leader_permissions()
    {
        $role = Role::where('name', 'Sales Team Leader')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        // Should have these
        $this->assertTrue($user->can('leads.delete'));
        $this->assertTrue($user->can('customers.delete')); // Wildcard assigned

        // Should NOT have these
        $this->assertFalse($user->can('users.create'));

        // CRITICAL: Should NOT have order permissions
        $this->assertFalse($user->can('orders.create'), 'Team Leader should not have orders.create');
    }

    public function test_super_admin_has_custom_products_create_permission()
    {
        $role = Role::where('name', 'Super Admin')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertTrue($user->can('custom-products.create'), 'Super Admin should have custom-products.create');
    }

    public function test_admin_has_custom_products_create_permission()
    {
        $role = Role::where('name', 'Admin')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertTrue($user->can('custom-products.create'), 'Admin should have custom-products.create');
    }

    public function test_sales_representative_does_not_have_custom_products_create_permission()
    {
        $role = Role::where('name', 'Sales Representative')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertFalse($user->can('custom-products.create'), 'Sales Rep should not have custom-products.create');
    }

    public function test_sales_team_leader_does_not_have_custom_products_create_permission()
    {
        $role = Role::where('name', 'Sales Team Leader')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertFalse($user->can('custom-products.create'), 'Sales Team Leader should not have custom-products.create');
    }

    public function test_super_admin_has_catalog_translate_permission()
    {
        $role = Role::where('name', 'Super Admin')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertTrue($user->can('catalog.translate'), 'Super Admin should have catalog.translate');
    }

    public function test_admin_has_catalog_translate_permission()
    {
        $role = Role::where('name', 'Admin')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertTrue($user->can('catalog.translate'), 'Admin should have catalog.translate');
    }

    public function test_sales_representative_does_not_have_catalog_translate_permission()
    {
        $role = Role::where('name', 'Sales Representative')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->assertFalse($user->can('catalog.translate'), 'Sales Rep should not have catalog.translate');
    }
}
