<?php

declare(strict_types=1);

namespace Tests\Feature\CustomProduct;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Country\Entities\Country;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class CustomProductAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    private User $salesRepUser;

    private Workspace $workspace;

    private Workspace $otherWorkspace;

    private UnitOfMeasure $uom;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Seed roles and permissions
        $this->seed(AuthorizationSeeder::class);

        // Create countries
        $country = Country::factory()->create(['code' => 'DE', 'name' => 'Germany']);
        $otherCountry = Country::factory()->create(['code' => 'PL', 'name' => 'Poland']);

        // Create workspaces
        $this->workspace = Workspace::factory()->create([
            'name' => 'Germany Workspace',
            'country_id' => $country->id,
        ]);

        $this->otherWorkspace = Workspace::factory()->create([
            'name' => 'Poland Workspace',
            'country_id' => $otherCountry->id,
        ]);

        // Create unit of measure
        $this->uom = UnitOfMeasure::create([
            'code' => 'stk',
            'symbol' => 'Stk',
            'conversion_factor' => 1.0,
            'translations' => [
                'de' => ['name' => 'Stück', 'symbol' => 'Stk'],
                'en' => ['name' => 'Piece', 'symbol' => 'pcs'],
            ],
            'active' => true,
        ]);

        // Create admin user with custom-products.create permission
        $adminRole = Role::where('name', 'Admin')->firstOrFail();
        $this->adminUser = User::factory()->create();
        $this->adminUser->roles()->attach($adminRole);
        $this->adminUser->workspaces()->attach($this->workspace);
        $this->adminUser->setActiveWorkspace($this->workspace->id);

        // Create sales rep user WITHOUT custom-products.create permission
        $salesRepRole = Role::where('name', 'Sales Representative')->firstOrFail();
        $this->salesRepUser = User::factory()->create();
        $this->salesRepUser->roles()->attach($salesRepRole);
        $this->salesRepUser->workspaces()->attach($this->workspace);
        $this->salesRepUser->setActiveWorkspace($this->workspace->id);
    }

    public function test_admin_can_create_custom_product(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->postJson('/api/custom-products', [
                'name' => 'Admin Custom Product',
                'unit_price' => 99.99,
                'uom_id' => $this->uom->id,
                'image' => UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('custom_products', [
            'name' => 'Admin Custom Product',
            'workspace_id' => $this->workspace->id,
        ]);
    }

    public function test_sales_rep_cannot_create_custom_product(): void
    {
        $response = $this->actingAs($this->salesRepUser)
            ->postJson('/api/custom-products', [
                'name' => 'Sales Rep Custom Product',
                'unit_price' => 99.99,
                'uom_id' => $this->uom->id,
                'image' => UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('custom_products', [
            'name' => 'Sales Rep Custom Product',
        ]);
    }

    public function test_admin_can_update_custom_product(): void
    {
        $customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->adminUser->id,
            'name' => 'Original Name',
            'unit_price' => 50.00,
            'uom_id' => $this->uom->id,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->putJson("/api/custom-products/{$customProduct->id}", [
                'name' => 'Updated Name',
                'unit_price' => 75.00,
                'uom_id' => $this->uom->id,
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_sales_rep_cannot_update_custom_product(): void
    {
        $customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->adminUser->id,
            'name' => 'Original Name',
            'unit_price' => 50.00,
            'uom_id' => $this->uom->id,
        ]);

        $response = $this->actingAs($this->salesRepUser)
            ->putJson("/api/custom-products/{$customProduct->id}", [
                'name' => 'Updated Name',
                'unit_price' => 75.00,
                'uom_id' => $this->uom->id,
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'name' => 'Original Name',
        ]);
    }

    public function test_admin_can_delete_custom_product(): void
    {
        $customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->adminUser->id,
            'uom_id' => $this->uom->id,
            'active' => true,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->deleteJson("/api/custom-products/{$customProduct->id}");

        $response->assertStatus(200);

        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'active' => false,
        ]);
    }

    public function test_sales_rep_cannot_delete_custom_product(): void
    {
        $customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->adminUser->id,
            'uom_id' => $this->uom->id,
            'active' => true,
        ]);

        $response = $this->actingAs($this->salesRepUser)
            ->deleteJson("/api/custom-products/{$customProduct->id}");

        $response->assertStatus(403);

        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'active' => true,
        ]);
    }

    public function test_admin_cannot_update_custom_product_from_other_workspace(): void
    {
        // Create product in other workspace (bypassing scope)
        $customProduct = CustomProduct::withoutGlobalScope('workspace')->create([
            'workspace_id' => $this->otherWorkspace->id,
            'created_by' => $this->adminUser->id,
            'name' => 'Other Workspace Product',
            'unit_price' => 50.00,
            'uom_id' => $this->uom->id,
            'active' => true,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->putJson("/api/custom-products/{$customProduct->id}", [
                'name' => 'Hacked Name',
                'unit_price' => 75.00,
                'uom_id' => $this->uom->id,
            ]);

        // Returns 404 because workspace scope filters out products from other workspaces
        // This is correct security behavior - user cannot access products outside their workspace
        $response->assertStatus(404);

        // Name should not have changed
        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'name' => 'Other Workspace Product',
        ]);
    }

    public function test_admin_cannot_delete_custom_product_from_other_workspace(): void
    {
        // Create product in other workspace (bypassing scope)
        $customProduct = CustomProduct::withoutGlobalScope('workspace')->create([
            'workspace_id' => $this->otherWorkspace->id,
            'created_by' => $this->adminUser->id,
            'name' => 'Other Workspace Product',
            'unit_price' => 50.00,
            'uom_id' => $this->uom->id,
            'active' => true,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->deleteJson("/api/custom-products/{$customProduct->id}");

        // Returns 404 because workspace scope filters out products from other workspaces
        // This is correct security behavior - user cannot access products outside their workspace
        $response->assertStatus(404);

        // Should still be active
        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'active' => true,
        ]);
    }

    public function test_super_admin_can_create_custom_product(): void
    {
        $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();
        $superAdminUser = User::factory()->create();
        $superAdminUser->roles()->attach($superAdminRole);
        $superAdminUser->workspaces()->attach($this->workspace);
        $superAdminUser->setActiveWorkspace($this->workspace->id);

        $response = $this->actingAs($superAdminUser)
            ->postJson('/api/custom-products', [
                'name' => 'Super Admin Product',
                'unit_price' => 199.99,
                'uom_id' => $this->uom->id,
                'image' => UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('custom_products', [
            'name' => 'Super Admin Product',
        ]);
    }

    public function test_unauthenticated_user_cannot_create_custom_product(): void
    {
        $response = $this->postJson('/api/custom-products', [
            'name' => 'Anonymous Product',
            'unit_price' => 99.99,
            'uom_id' => $this->uom->id,
            'image' => UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg'),
        ]);

        $response->assertStatus(401);
    }
}
