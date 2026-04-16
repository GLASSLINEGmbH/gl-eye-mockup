<?php

declare(strict_types=1);

namespace Tests\Feature\Catalog;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class AttributeTranslationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    private Country $country;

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

        // Mock permission resolver
        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturn(true);
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn(['catalog.update']);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);
    }

    public function test_authorized_user_can_fetch_attributes_with_translations(): void
    {
        // Create attributes
        $attribute1 = Attribute::factory()->create([
            'code' => 'delivery_length',
            'name' => 'Lieferlänge',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'de' => ['name' => 'Lieferlänge'],
                'en' => ['name' => 'Delivery Length'],
            ],
        ]);

        $attribute2 = Attribute::factory()->create([
            'code' => 'surface_finish',
            'name' => 'Oberflächenfinish',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'de' => ['name' => 'Oberflächenfinish'],
                'en' => ['name' => 'Surface Finish'],
            ],
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/catalog/translations/attributes');

        $response->assertOk()
            ->assertJsonStructure([
                'attributes' => [
                    '*' => ['id', 'code', 'name', 'original_name', 'translations', 'type'],
                ],
            ])
            ->assertJsonCount(2, 'attributes')
            ->assertJsonPath('attributes.0.original_name', 'Delivery Length');
    }

    public function test_authorized_user_can_update_attribute_translations(): void
    {
        // Create an attribute
        $attribute = Attribute::factory()->create([
            'code' => 'delivery_length',
            'name' => 'Lieferlänge',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'de' => ['name' => 'Lieferlänge'],
                'en' => ['name' => 'Delivery Length'],
            ],
        ]);

        $payload = [
            'locale' => 'pl',
            'attributes' => [
                [
                    'id' => $attribute->id,
                    'translation' => 'Długość dostawy',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/attributes', $payload);

        $response->assertOk()
            ->assertJson([
                'message' => 'Translations updated successfully',
                'updated_count' => 1,
            ]);

        // Verify the translation was saved
        $attribute->refresh();
        $this->assertEquals('Długość dostawy', $attribute->translations['pl']['name']);
        $this->assertEquals('Lieferlänge', $attribute->translations['de']['name']); // Original translation preserved
        $this->assertEquals('Delivery Length', $attribute->translations['en']['name']); // English preserved
    }

    public function test_translation_updates_preserve_existing_translations(): void
    {
        $attribute = Attribute::factory()->create([
            'code' => 'test_attribute',
            'name' => 'Test Attribut',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'de' => ['name' => 'Test Attribut'],
                'en' => ['name' => 'Test Attribute'],
                'fr' => ['name' => 'Attribut de test'],
            ],
        ]);

        $payload = [
            'locale' => 'pl',
            'attributes' => [
                [
                    'id' => $attribute->id,
                    'translation' => 'Atrybut testowy',
                ],
            ],
        ];

        $this->actingAs($this->user)
            ->putJson('/catalog/translations/attributes', $payload)
            ->assertOk();

        $attribute->refresh();
        $this->assertEquals('Atrybut testowy', $attribute->translations['pl']['name']);
        $this->assertEquals('Test Attribut', $attribute->translations['de']['name']);
        $this->assertEquals('Test Attribute', $attribute->translations['en']['name']);
        $this->assertEquals('Attribut de test', $attribute->translations['fr']['name']);
    }

    public function test_validation_rejects_invalid_locale_codes(): void
    {
        $attribute = Attribute::factory()->create([
            'code' => 'test',
            'name' => 'Test',
            'type' => 'string',
            'active' => true,
        ]);

        $payload = [
            'locale' => 'invalid_locale',
            'attributes' => [
                [
                    'id' => $attribute->id,
                    'translation' => 'Test',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/attributes', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['locale']);
    }

    public function test_validation_rejects_invalid_attribute_ids(): void
    {
        $payload = [
            'locale' => 'pl',
            'attributes' => [
                [
                    'id' => 99999, // Non-existent ID
                    'translation' => 'Test',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/attributes', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['attributes.0.id']);
    }

    public function test_validation_requires_translation_text(): void
    {
        $attribute = Attribute::factory()->create([
            'code' => 'test',
            'name' => 'Test',
            'type' => 'string',
            'active' => true,
        ]);

        $payload = [
            'locale' => 'pl',
            'attributes' => [
                [
                    'id' => $attribute->id,
                    'translation' => '', // Empty translation
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/attributes', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['attributes.0.translation']);
    }

    public function test_unauthorized_user_cannot_access_endpoints(): void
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

        $response = $this->actingAs($unauthorizedUser)
            ->getJson('/catalog/translations/attributes');

        $response->assertStatus(403);

        $attribute = Attribute::factory()->create([
            'code' => 'test',
            'name' => 'Test',
            'type' => 'string',
            'active' => true,
        ]);

        $payload = [
            'locale' => 'pl',
            'attributes' => [
                ['id' => $attribute->id, 'translation' => 'Test'],
            ],
        ];

        $response = $this->actingAs($unauthorizedUser)
            ->putJson('/catalog/translations/attributes', $payload);

        $response->assertStatus(403);
    }

    public function test_can_update_multiple_attributes_in_bulk(): void
    {
        $attribute1 = Attribute::factory()->create([
            'code' => 'attr1',
            'name' => 'Attribute 1',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'en' => ['name' => 'Attribute 1'],
            ],
        ]);

        $attribute2 = Attribute::factory()->create([
            'code' => 'attr2',
            'name' => 'Attribute 2',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'en' => ['name' => 'Attribute 2'],
            ],
        ]);

        $attribute3 = Attribute::factory()->create([
            'code' => 'attr3',
            'name' => 'Attribute 3',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'en' => ['name' => 'Attribute 3'],
            ],
        ]);

        $payload = [
            'locale' => 'pl',
            'attributes' => [
                ['id' => $attribute1->id, 'translation' => 'Atrybut 1'],
                ['id' => $attribute2->id, 'translation' => 'Atrybut 2'],
                ['id' => $attribute3->id, 'translation' => 'Atrybut 3'],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/attributes', $payload);

        $response->assertOk()
            ->assertJson(['updated_count' => 3]);

        $attribute1->refresh();
        $attribute2->refresh();
        $attribute3->refresh();

        $this->assertEquals('Atrybut 1', $attribute1->translations['pl']['name']);
        $this->assertEquals('Atrybut 2', $attribute2->translations['pl']['name']);
        $this->assertEquals('Atrybut 3', $attribute3->translations['pl']['name']);
    }

    public function test_can_filter_attributes_by_category(): void
    {
        $category = Category::factory()->create([
            'name' => 'Test Category',
            'type' => CategoryType::ComponentType,
            'translations' => ['en' => ['name' => 'Test Category']],
        ]);

        // Create attribute for the category
        $attribute1 = Attribute::factory()->create([
            'code' => 'category_attr',
            'name' => 'Category Attribute',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'en' => ['name' => 'Category Attribute'],
            ],
        ]);
        $category->attributes()->attach($attribute1->id);

        // Create another attribute not in the category
        $attribute2 = Attribute::factory()->create([
            'code' => 'other_attr',
            'name' => 'Other Attribute',
            'type' => 'string',
            'active' => true,
            'translations' => [
                'en' => ['name' => 'Other Attribute'],
            ],
        ]);

        // Fetch attributes for the category
        $response = $this->actingAs($this->user)
            ->getJson("/catalog/translations/attributes?category_id={$category->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'attributes')
            ->assertJsonPath('attributes.0.original_name', 'Category Attribute');
    }
}
