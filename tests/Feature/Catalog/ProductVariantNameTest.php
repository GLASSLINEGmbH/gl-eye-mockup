<?php

declare(strict_types=1);

namespace Tests\Feature\Catalog;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Entities\Product;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class ProductVariantNameTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    private Country $country;

    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        // Create country with Polish locale
        $this->country = Country::factory()->create([
            'code' => 'PL',
            'name' => 'Poland',
            'locale' => 'pl',
        ]);

        // Create workspace
        $this->workspace = Workspace::factory()->create([
            'name' => 'Test Workspace',
            'country_id' => $this->country->id,
        ]);

        // Create user and assign to workspace
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);

        // Create UOM
        $uom = UnitOfMeasure::factory()->create([
            'code' => 'M',
            'symbol' => 'm',
        ]);

        // Create collection
        $collection = Collection::factory()->create([
            'name' => 'Test Collection',
        ]);

        // Create product
        $product = Product::factory()->create([
            'name' => 'Test Product',
            'collection_id' => $collection->id,
        ]);

        // Create variant
        $this->variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'collection_id' => $collection->id,
            'sku' => 'TEST-001',
            'name' => 'Test Variant',
            'uom_id' => $uom->id,
            'translations' => [
                'de' => ['name' => 'Test Variante'],
                'en' => ['name' => 'Test Variant'],
            ],
        ]);

        // Mock permission resolver
        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturn(true);
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn(['catalog.update']);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);
    }

    public function test_authorized_user_can_update_variant_name_translation(): void
    {
        $payload = [
            'locale' => 'pl',
            'name' => 'Wariant testowy',
        ];

        $response = $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload);

        $response->assertOk()
            ->assertJson([
                'message' => 'Translation updated successfully',
                'variant' => [
                    'id' => $this->variant->id,
                ],
            ]);

        // Verify the translation was saved
        $this->variant->refresh();
        $this->assertEquals('Wariant testowy', $this->variant->translations['pl']['name']);
        $this->assertEquals('Test Variante', $this->variant->translations['de']['name']); // Original translation preserved
        $this->assertEquals('Test Variant', $this->variant->translations['en']['name']); // English preserved
    }

    public function test_translation_updates_preserve_existing_translations(): void
    {
        $this->variant->update([
            'translations' => [
                'de' => ['name' => 'Test Variante'],
                'en' => ['name' => 'Test Variant'],
                'fr' => ['name' => 'Variante de test'],
            ],
        ]);

        $payload = [
            'locale' => 'pl',
            'name' => 'Wariant testowy',
        ];

        $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload)
            ->assertOk();

        $this->variant->refresh();
        $this->assertEquals('Wariant testowy', $this->variant->translations['pl']['name']);
        $this->assertEquals('Test Variante', $this->variant->translations['de']['name']);
        $this->assertEquals('Test Variant', $this->variant->translations['en']['name']);
        $this->assertEquals('Variante de test', $this->variant->translations['fr']['name']);
    }

    public function test_validation_rejects_invalid_locale_codes(): void
    {
        $payload = [
            'locale' => 'invalid_locale',
            'name' => 'Test',
        ];

        $response = $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['locale']);
    }

    public function test_validation_requires_name_field(): void
    {
        $payload = [
            'locale' => 'pl',
            'name' => '', // Empty name
        ];

        $response = $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_validation_rejects_names_exceeding_500_characters(): void
    {
        $payload = [
            'locale' => 'pl',
            'name' => str_repeat('a', 501), // 501 characters
        ];

        $response = $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_unauthorized_user_cannot_update_variant_names(): void
    {
        // Create a user without catalog.update permission
        $unauthorizedUser = User::factory()->create();
        $unauthorizedUser->workspaces()->attach($this->workspace);
        $unauthorizedUser->setActiveWorkspace($this->workspace->id);

        // Mock permission resolver to deny access
        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturn(false);
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn([]);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);

        $payload = [
            'locale' => 'pl',
            'name' => 'Test',
        ];

        $response = $this->actingAs($unauthorizedUser)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload);

        $response->assertStatus(403);
    }

    public function test_can_update_variant_name_multiple_times_idempotent(): void
    {
        $payload = [
            'locale' => 'pl',
            'name' => 'Wariant testowy',
        ];

        // First update
        $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload)
            ->assertOk();

        $this->variant->refresh();
        $firstUpdateTranslations = $this->variant->translations;

        // Second update with same data
        $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload)
            ->assertOk();

        $this->variant->refresh();
        $this->assertEquals($firstUpdateTranslations, $this->variant->translations);
        $this->assertEquals('Wariant testowy', $this->variant->translations['pl']['name']);

        // Third update with different Polish name
        $payload['name'] = 'Nowy wariant testowy';
        $this->actingAs($this->user)
            ->patchJson("/catalog/variants/{$this->variant->id}/name", $payload)
            ->assertOk();

        $this->variant->refresh();
        $this->assertEquals('Nowy wariant testowy', $this->variant->translations['pl']['name']);
        $this->assertEquals('Test Variante', $this->variant->translations['de']['name']);
        $this->assertEquals('Test Variant', $this->variant->translations['en']['name']);
    }
}
