<?php

declare(strict_types=1);

namespace Tests\Feature\Pricing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Pricing\Entities\Price;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class MinimumPriceTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $admin;
    private User $priceManager;
    private User $salesRep;
    private Workspace $workspace;
    private PriceList $priceList;
    private Price $price;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AuthorizationSeeder::class);

        $country = Country::factory()->create(['code' => 'DE', 'name' => 'Germany']);
        $this->workspace = Workspace::factory()->create([
            'name' => 'Germany',
            'country_id' => $country->id,
        ]);

        $uom = UnitOfMeasure::factory()->create();
        $variant = ProductVariant::factory()->create();

        $this->priceList = PriceList::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $this->price = Price::factory()->create([
            'price_list_id' => $this->priceList->id,
            'variant_id' => $variant->id,
            'uom_id' => $uom->id,
            'amount' => 100.0000,
            'minimum_price' => 80.0000,
        ]);

        // Super Admin
        $this->superAdmin = User::factory()->create();
        $this->superAdmin->roles()->attach(Role::where('name', 'Super Admin')->first());
        $this->superAdmin->workspaces()->attach($this->workspace);
        $this->superAdmin->setActiveWorkspace($this->workspace->id);

        // Admin
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::where('name', 'Admin')->first());
        $this->admin->workspaces()->attach($this->workspace);
        $this->admin->setActiveWorkspace($this->workspace->id);

        // Price Manager
        $this->priceManager = User::factory()->create();
        $this->priceManager->roles()->attach(Role::where('name', 'Price Manager')->first());
        $this->priceManager->workspaces()->attach($this->workspace);
        $this->priceManager->setActiveWorkspace($this->workspace->id);

        // Sales Rep (no pricing access)
        $this->salesRep = User::factory()->create();
        $this->salesRep->roles()->attach(Role::where('name', 'Sales Representative')->first());
        $this->salesRep->workspaces()->attach($this->workspace);
        $this->salesRep->setActiveWorkspace($this->workspace->id);
    }

    public function test_super_admin_can_update_minimum_price(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patch("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 110.00,
                'minimum_price' => 90.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('prices', [
            'id' => $this->price->id,
            'minimum_price' => 90.0000,
        ]);
    }

    public function test_price_manager_can_update_minimum_price(): void
    {
        $response = $this->actingAs($this->priceManager)
            ->patch("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 110.00,
                'minimum_price' => 85.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('prices', [
            'id' => $this->price->id,
            'minimum_price' => 85.0000,
        ]);
    }

    public function test_admin_cannot_update_minimum_price(): void
    {
        // Admin sending minimum_price should get 403
        $response = $this->actingAs($this->admin)
            ->patchJson("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 110.00,
                'minimum_price' => 50.00,
            ]);

        $response->assertStatus(403);

        // minimum_price should NOT have changed
        $this->assertDatabaseHas('prices', [
            'id' => $this->price->id,
            'minimum_price' => 80.0000,
        ]);
    }

    public function test_admin_can_update_price_amount_without_minimum(): void
    {
        // Admin can update amount when NOT sending minimum_price
        $response = $this->actingAs($this->admin)
            ->patch("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 150.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('prices', [
            'id' => $this->price->id,
            'amount' => 150.0000,
            'minimum_price' => 80.0000, // unchanged
        ]);
    }

    public function test_price_amount_updates_without_minimum_price(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patch("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 150.00,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('prices', [
            'id' => $this->price->id,
            'amount' => 150.0000,
            'minimum_price' => 80.0000, // Should remain unchanged
        ]);
    }

    public function test_minimum_price_validation_requires_numeric(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patchJson("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 100.00,
                'minimum_price' => 'not-a-number',
            ]);

        $response->assertStatus(422);
    }

    public function test_minimum_price_validation_requires_non_negative(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->patchJson("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 100.00,
                'minimum_price' => -10.00,
            ]);

        $response->assertStatus(422);
    }

    public function test_sales_rep_cannot_update_prices(): void
    {
        $response = $this->actingAs($this->salesRep)
            ->patchJson("/pricing/{$this->priceList->id}/prices/{$this->price->id}", [
                'amount' => 200.00,
            ]);

        $response->assertStatus(403);
    }
}
