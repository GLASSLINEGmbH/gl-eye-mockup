<?php

declare(strict_types=1);

namespace Tests\Feature\CustomProduct;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Country\Entities\Country;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class CustomProductControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    private Workspace $otherWorkspace;

    private Country $country;

    private Country $otherCountry;

    private UnitOfMeasure $uom;

    protected function setUp(): void
    {
        parent::setUp();

        // Fake storage for image uploads
        Storage::fake('public');

        // Create countries
        $this->country = Country::factory()->create([
            'code' => 'DE',
            'name' => 'Germany',
        ]);

        $this->otherCountry = Country::factory()->create([
            'code' => 'PL',
            'name' => 'Poland',
        ]);

        // Create workspaces (each with unique country_id)
        $this->workspace = Workspace::factory()->create([
            'name' => 'Germany Workspace',
            'country_id' => $this->country->id,
        ]);

        $this->otherWorkspace = Workspace::factory()->create([
            'name' => 'Poland Workspace',
            'country_id' => $this->otherCountry->id,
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

        // Create user and assign to workspace
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);

        // Mock permission resolver - return false for wildcard to test workspace scoping
        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturnUsing(function ($user, $permission) {
            // Return false for wildcard permission, true for others
            return $permission !== '*';
        });
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn([]);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);
    }

    public function test_can_create_custom_product(): void
    {
        $response = $this->actingAs($this->user)
            ->post('/api/custom-products', [
                'name' => 'Test Custom Product',
                'sku' => 'TCP-001',
                'unit_price' => 99.99,
                'uom_id' => $this->uom->id,
                'description' => 'A test custom product',
                'image' => UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'custom_product_id',
                    'is_custom',
                    'sku',
                    'name',
                    'description',
                    'unit_price',
                    'uom',
                    'price',
                    'active',
                ],
            ]);

        $this->assertDatabaseHas('custom_products', [
            'name' => 'Test Custom Product',
            'sku' => 'TCP-001',
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->user->id,
        ]);
    }

    public function test_can_create_custom_product_without_optional_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->post('/api/custom-products', [
                'name' => 'Minimal Product',
                'unit_price' => 50.00,
                'uom_id' => $this->uom->id,
                'image' => UploadedFile::fake()->create('minimal.png', 100, 'image/png'),
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('custom_products', [
            'name' => 'Minimal Product',
            'sku' => null,
            'description' => null,
            'workspace_id' => $this->workspace->id,
        ]);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/custom-products', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'unit_price', 'uom_id', 'image']);
    }

    public function test_validation_fails_with_invalid_uom(): void
    {
        $response = $this->actingAs($this->user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/api/custom-products', [
                'name' => 'Test Product',
                'unit_price' => 99.99,
                'uom_id' => 99999,
                'image' => UploadedFile::fake()->create('test.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['uom_id']);
    }

    public function test_can_update_custom_product(): void
    {
        $customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->user->id,
            'name' => 'Original Name',
            'unit_price' => 50.00,
            'uom_id' => $this->uom->id,
        ]);

        $response = $this->actingAs($this->user)
            ->putJson("/api/custom-products/{$customProduct->id}", [
                'name' => 'Updated Name',
                'unit_price' => 75.00,
                'uom_id' => $this->uom->id,
                'sku' => 'UPD-001',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name.de', 'Updated Name');

        $this->assertEquals(75.00, $response->json('data.unit_price'));

        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'name' => 'Updated Name',
            'unit_price' => 75.00,
            'sku' => 'UPD-001',
        ]);
    }

    public function test_can_delete_custom_product(): void
    {
        $customProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->user->id,
            'uom_id' => $this->uom->id,
            'active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->deleteJson("/api/custom-products/{$customProduct->id}");

        $response->assertStatus(200);

        // Verify soft delete (active = false)
        $this->assertDatabaseHas('custom_products', [
            'id' => $customProduct->id,
            'active' => false,
        ]);
    }

    public function test_custom_products_are_workspace_scoped(): void
    {
        // First authenticate as user (who only has access to Germany workspace)
        $this->actingAs($this->user);

        // Create custom product in Germany workspace
        $germanyProduct = CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->user->id,
            'name' => 'Germany Product',
            'uom_id' => $this->uom->id,
        ]);

        // Create custom product in Poland workspace (bypassing scope for creation)
        $polandProduct = CustomProduct::withoutGlobalScope('workspace')->create([
            'workspace_id' => $this->otherWorkspace->id,
            'created_by' => $this->user->id,
            'name' => 'Poland Product',
            'uom_id' => $this->uom->id,
            'unit_price' => 100,
            'active' => true,
        ]);

        // Query should only return Germany workspace products (user's allowed workspace)
        $products = CustomProduct::all();

        $this->assertCount(1, $products);
        $this->assertEquals('Germany Product', $products->first()->name);

        // Verify both products exist in database without scope
        $allProducts = CustomProduct::withoutGlobalScope('workspace')->get();
        $this->assertCount(2, $allProducts);
    }

    public function test_can_get_unit_of_measures(): void
    {
        // Create additional UoM
        UnitOfMeasure::create([
            'code' => 'm',
            'symbol' => 'm',
            'conversion_factor' => 1.0,
            'translations' => [
                'de' => ['name' => 'Meter', 'symbol' => 'm'],
                'en' => ['name' => 'Meter', 'symbol' => 'm'],
            ],
            'active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/custom-products/unit-of-measures');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'code', 'symbol', 'name'],
                ],
            ]);

        $this->assertCount(2, $response->json('data'));
    }

    public function test_sku_must_be_unique_per_workspace(): void
    {
        CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->user->id,
            'sku' => 'UNIQUE-SKU',
            'uom_id' => $this->uom->id,
        ]);

        $response = $this->actingAs($this->user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/api/custom-products', [
                'name' => 'Another Product',
                'sku' => 'UNIQUE-SKU',
                'unit_price' => 100.00,
                'uom_id' => $this->uom->id,
                'image' => UploadedFile::fake()->create('another.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sku']);
    }

    public function test_same_sku_allowed_in_different_workspaces(): void
    {
        // Create product with SKU in Germany workspace
        CustomProduct::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_by' => $this->user->id,
            'sku' => 'SHARED-SKU',
            'uom_id' => $this->uom->id,
        ]);

        // Switch to other workspace
        $this->user->workspaces()->attach($this->otherWorkspace);
        $this->user->setActiveWorkspace($this->otherWorkspace->id);

        // Should be able to create same SKU in different workspace
        $response = $this->actingAs($this->user)
            ->post('/api/custom-products', [
                'name' => 'Poland Product',
                'sku' => 'SHARED-SKU',
                'unit_price' => 100.00,
                'uom_id' => $this->uom->id,
                'image' => UploadedFile::fake()->create('poland.jpg', 100, 'image/jpeg'),
            ]);

        $response->assertStatus(201);
    }
}
