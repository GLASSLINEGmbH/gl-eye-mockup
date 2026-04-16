<?php

declare(strict_types=1);

namespace Tests\Feature\Pricing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Country\Entities\Country;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class CustomProductPricingTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $priceManager;
    private User $admin;
    private Workspace $workspace;
    private PriceList $priceList;
    private CustomProduct $customProduct;
    private UnitOfMeasure $uom;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AuthorizationSeeder::class);

        $country = Country::factory()->create(['code' => 'DE', 'name' => 'Germany']);
        $this->workspace = Workspace::factory()->create([
            'name' => 'Germany',
            'country_id' => $country->id,
        ]);

        $this->uom = UnitOfMeasure::factory()->create();

        $this->priceList = PriceList::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        // Super Admin
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->roles()->attach(Role::where('name', 'Super Admin')->first());
        $this->superAdmin->workspaces()->attach($this->workspace);
        $this->superAdmin->setActiveWorkspace($this->workspace->id);

        // Price Manager
        $this->priceManager = User::factory()->create();
        $this->priceManager->roles()->attach(Role::where('name', 'Price Manager')->first());
        $this->priceManager->workspaces()->attach($this->workspace);
        $this->priceManager->setActiveWorkspace($this->workspace->id);

        // Admin
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::where('name', 'Admin')->first());
        $this->admin->workspaces()->attach($this->workspace);
        $this->admin->setActiveWorkspace($this->workspace->id);

        $this->customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->superAdmin->id,
            'unit_price' => 120.00,
            'minimum_price' => 100.00,
            'uom_id' => $this->uom->id,
            'active' => true,
        ]);
    }

    public function test_super_admin_can_update_custom_product_price(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patch("/pricing/{$this->priceList->id}/custom-products/{$this->customProduct->id}", [
                'unit_price' => 150.00,
                'minimum_price' => 120.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('custom_products', [
            'id' => $this->customProduct->id,
            'unit_price' => 150.0000,
            'minimum_price' => 120.0000,
        ]);
    }

    public function test_price_manager_can_update_custom_product_price(): void
    {
        $response = $this->actingAs($this->priceManager)
            ->patch("/pricing/{$this->priceList->id}/custom-products/{$this->customProduct->id}", [
                'unit_price' => 130.00,
                'minimum_price' => 110.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('custom_products', [
            'id' => $this->customProduct->id,
            'unit_price' => 130.0000,
            'minimum_price' => 110.0000,
        ]);
    }

    public function test_admin_cannot_update_custom_product_minimum_price(): void
    {
        // Admin sending minimum_price should get 403
        $response = $this->actingAs($this->admin)
            ->patchJson("/pricing/{$this->priceList->id}/custom-products/{$this->customProduct->id}", [
                'unit_price' => 140.00,
                'minimum_price' => 50.00,
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('custom_products', [
            'id' => $this->customProduct->id,
            'minimum_price' => 100.0000, // unchanged
        ]);
    }

    public function test_admin_can_update_custom_product_unit_price_only(): void
    {
        // Admin can update unit_price when NOT sending minimum_price
        $response = $this->actingAs($this->admin)
            ->patch("/pricing/{$this->priceList->id}/custom-products/{$this->customProduct->id}", [
                'unit_price' => 140.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('custom_products', [
            'id' => $this->customProduct->id,
            'unit_price' => 140.0000,
            'minimum_price' => 100.0000, // unchanged
        ]);
    }

    public function test_can_update_custom_product_active_status(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patch("/pricing/{$this->priceList->id}/custom-products/{$this->customProduct->id}", [
                'active' => false,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('custom_products', [
            'id' => $this->customProduct->id,
            'active' => false,
        ]);
    }

    public function test_custom_product_price_validation(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patchJson("/pricing/{$this->priceList->id}/custom-products/{$this->customProduct->id}", [
                'unit_price' => -50.00,
            ]);

        $response->assertStatus(422);
    }
}
