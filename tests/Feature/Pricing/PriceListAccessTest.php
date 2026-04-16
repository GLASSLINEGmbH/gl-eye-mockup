<?php

declare(strict_types=1);

namespace Tests\Feature\Pricing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class PriceListAccessTest extends TestCase
{
    use RefreshDatabase;

    private Workspace $workspace;
    private PriceList $priceList;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AuthorizationSeeder::class);

        $country = Country::factory()->create(['code' => 'DE', 'name' => 'Germany']);
        $this->workspace = Workspace::factory()->create([
            'name' => 'Germany',
            'country_id' => $country->id,
        ]);

        $this->priceList = PriceList::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);
    }

    private function createUserWithRole(string $roleName): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $roleName)->first());
        $user->workspaces()->attach($this->workspace);
        $user->setActiveWorkspace($this->workspace->id);

        return $user;
    }

    public function test_super_admin_can_access_price_list_index(): void
    {
        $user = $this->createUserWithRole('Super Admin');

        $response = $this->actingAs($user)->get('/pricing');

        $response->assertStatus(200);
    }

    public function test_admin_can_access_price_list_index(): void
    {
        $user = $this->createUserWithRole('Admin');

        $response = $this->actingAs($user)->get('/pricing');

        $response->assertStatus(200);
    }

    public function test_price_manager_can_access_price_list_index(): void
    {
        $user = $this->createUserWithRole('Price Manager');

        $response = $this->actingAs($user)->get('/pricing');

        $response->assertStatus(200);
    }

    public function test_sales_rep_cannot_access_price_list_index(): void
    {
        $user = $this->createUserWithRole('Sales Representative');

        $response = $this->actingAs($user)->get('/pricing');

        $response->assertStatus(403);
    }

    public function test_super_admin_can_view_price_list_detail(): void
    {
        $user = $this->createUserWithRole('Super Admin');

        $response = $this->actingAs($user)->get("/pricing/{$this->priceList->id}");

        $response->assertStatus(200);
    }

    public function test_price_manager_can_view_price_list_detail(): void
    {
        $user = $this->createUserWithRole('Price Manager');

        $response = $this->actingAs($user)->get("/pricing/{$this->priceList->id}");

        $response->assertStatus(200);
    }

    public function test_sales_rep_cannot_view_price_list_detail(): void
    {
        $user = $this->createUserWithRole('Sales Representative');

        $response = $this->actingAs($user)->get("/pricing/{$this->priceList->id}");

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_pricing(): void
    {
        $response = $this->get('/pricing');

        $response->assertRedirect('/login');
    }

    public function test_super_admin_can_delete_non_default_price_list(): void
    {
        $user = $this->createUserWithRole('Super Admin');
        $nonDefaultList = PriceList::factory()->create([
            'workspace_id' => $this->workspace->id,
            'is_default' => false,
        ]);

        $response = $this->actingAs($user)->delete("/pricing/{$nonDefaultList->id}");

        // destroy() returns redirect to pricing.index
        $response->assertRedirect(route('pricing.index'));
    }

    public function test_price_manager_cannot_delete_price_list(): void
    {
        $user = $this->createUserWithRole('Price Manager');
        $nonDefaultList = PriceList::factory()->create([
            'workspace_id' => $this->workspace->id,
            'is_default' => false,
        ]);

        // Price Manager does NOT have catalog.delete-pricing permission
        $response = $this->actingAs($user)->deleteJson("/pricing/{$nonDefaultList->id}");

        $response->assertStatus(403);
    }

    public function test_admin_cannot_delete_price_list(): void
    {
        $user = $this->createUserWithRole('Admin');
        $nonDefaultList = PriceList::factory()->create([
            'workspace_id' => $this->workspace->id,
            'is_default' => false,
        ]);

        // Admin has catalog.* which expands to manage-products, manage-categories,
        // manage-pricing, delete-pricing, translate — but delete-pricing gate
        // is hardcoded to Super Admin only
        $response = $this->actingAs($user)->deleteJson("/pricing/{$nonDefaultList->id}");

        $response->assertStatus(403);
    }
}
