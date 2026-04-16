<?php

declare(strict_types=1);

namespace Tests\Feature\Catalog;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class CategoryTranslationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    private Country $country;

    private Collection $collection;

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

        // Create a general category
        $generalCategory = Category::factory()->create([
            'name' => 'General Category',
            'type' => CategoryType::GeneralCategory,
        ]);

        // Create a collection (system)
        $this->collection = Collection::factory()->create([
            'name' => 'Test System',
            'category_id' => $generalCategory->id,
        ]);

        // Mock permission resolver
        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturn(true);
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn(['catalog.update']);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);
    }

    public function test_authorized_user_can_fetch_categories_with_translations(): void
    {
        // Create categories for the collection
        $category1 = Category::factory()->create([
            'name' => 'Tragprofil montageset fur glass',
            'type' => CategoryType::ComponentType,
            'translations' => [
                'de' => ['name' => 'Tragprofil'],
                'en' => ['name' => 'Carrier profile'],
            ],
        ]);

        $category2 = Category::factory()->create([
            'name' => 'Aluminium corner profile',
            'type' => CategoryType::ComponentType,
            'translations' => [
                'de' => ['name' => 'Aluminium Eckprofil'],
            ],
        ]);

        // Attach categories to collection
        $this->collection->componentCategories()->attach([$category1->id, $category2->id]);

        $response = $this->actingAs($this->user)
            ->getJson("/catalog/translations/categories?collection_id={$this->collection->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'categories' => [
                    '*' => ['id', 'name', 'original_name', 'translations', 'type'],
                ],
            ])
            ->assertJsonCount(2, 'categories')
            ->assertJsonPath('categories.0.original_name', 'Carrier profile');
    }

    public function test_authorized_user_can_update_category_translations(): void
    {
        // Create a category
        $category = Category::factory()->create([
            'name' => 'Tragprofil montageset fur glass',
            'type' => CategoryType::ComponentType,
            'translations' => [
                'de' => ['name' => 'Tragprofil'],
            ],
        ]);

        $payload = [
            'locale' => 'pl',
            'categories' => [
                [
                    'id' => $category->id,
                    'translation' => 'Profil noszy',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/categories', $payload);

        $response->assertOk()
            ->assertJson([
                'message' => 'Translations updated successfully',
                'updated_count' => 1,
            ]);

        // Verify the translation was saved
        $category->refresh();
        $this->assertEquals('Profil noszy', $category->translations['pl']['name']);
        $this->assertEquals('Tragprofil', $category->translations['de']['name']); // Original translation preserved
    }

    public function test_translation_updates_preserve_existing_translations(): void
    {
        $category = Category::factory()->create([
            'name' => 'Test Category',
            'type' => CategoryType::ComponentType,
            'translations' => [
                'de' => ['name' => 'Testkategorie'],
                'en' => ['name' => 'Test Category English'],
                'fr' => ['name' => 'Catégorie de test'],
            ],
        ]);

        $payload = [
            'locale' => 'pl',
            'categories' => [
                [
                    'id' => $category->id,
                    'translation' => 'Kategoria testowa',
                ],
            ],
        ];

        $this->actingAs($this->user)
            ->putJson('/catalog/translations/categories', $payload)
            ->assertOk();

        $category->refresh();
        $this->assertEquals('Kategoria testowa', $category->translations['pl']['name']);
        $this->assertEquals('Testkategorie', $category->translations['de']['name']);
        $this->assertEquals('Test Category English', $category->translations['en']['name']);
        $this->assertEquals('Catégorie de test', $category->translations['fr']['name']);
    }

    public function test_validation_rejects_invalid_locale_codes(): void
    {
        $category = Category::factory()->create([
            'name' => 'Test Category',
            'type' => CategoryType::ComponentType,
        ]);

        $payload = [
            'locale' => 'invalid_locale',
            'categories' => [
                [
                    'id' => $category->id,
                    'translation' => 'Test',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/categories', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['locale']);
    }

    public function test_validation_rejects_invalid_category_ids(): void
    {
        $payload = [
            'locale' => 'pl',
            'categories' => [
                [
                    'id' => 99999, // Non-existent ID
                    'translation' => 'Test',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/categories', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['categories.0.id']);
    }

    public function test_validation_requires_translation_text(): void
    {
        $category = Category::factory()->create([
            'name' => 'Test Category',
            'type' => CategoryType::ComponentType,
        ]);

        $payload = [
            'locale' => 'pl',
            'categories' => [
                [
                    'id' => $category->id,
                    'translation' => '', // Empty translation
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/categories', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['categories.0.translation']);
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
            ->getJson('/catalog/translations/categories');

        $response->assertStatus(403);

        $category = Category::factory()->create([
            'name' => 'Test',
            'type' => CategoryType::ComponentType,
        ]);

        $payload = [
            'locale' => 'pl',
            'categories' => [
                ['id' => $category->id, 'translation' => 'Test'],
            ],
        ];

        $response = $this->actingAs($unauthorizedUser)
            ->putJson('/catalog/translations/categories', $payload);

        $response->assertStatus(403);
    }

    public function test_can_update_multiple_categories_in_bulk(): void
    {
        $category1 = Category::factory()->create([
            'name' => 'Category 1',
            'type' => CategoryType::ComponentType,
        ]);

        $category2 = Category::factory()->create([
            'name' => 'Category 2',
            'type' => CategoryType::ComponentType,
        ]);

        $category3 = Category::factory()->create([
            'name' => 'Category 3',
            'type' => CategoryType::ComponentType,
        ]);

        $payload = [
            'locale' => 'pl',
            'categories' => [
                ['id' => $category1->id, 'translation' => 'Kategoria 1'],
                ['id' => $category2->id, 'translation' => 'Kategoria 2'],
                ['id' => $category3->id, 'translation' => 'Kategoria 3'],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->putJson('/catalog/translations/categories', $payload);

        $response->assertOk()
            ->assertJson(['updated_count' => 3]);

        $category1->refresh();
        $category2->refresh();
        $category3->refresh();

        $this->assertEquals('Kategoria 1', $category1->translations['pl']['name']);
        $this->assertEquals('Kategoria 2', $category2->translations['pl']['name']);
        $this->assertEquals('Kategoria 3', $category3->translations['pl']['name']);
    }

    public function test_can_filter_categories_by_collection(): void
    {
        // Create another collection
        $generalCategory = Category::factory()->create([
            'name' => 'Another General Category',
            'type' => CategoryType::GeneralCategory,
        ]);

        $anotherCollection = Collection::factory()->create([
            'name' => 'Another System',
            'category_id' => $generalCategory->id,
        ]);

        // Create categories for first collection
        $category1 = Category::factory()->create([
            'name' => 'Collection 1 Category',
            'type' => CategoryType::ComponentType,
            'translations' => ['en' => ['name' => 'Collection 1 Category']],
        ]);
        $this->collection->componentCategories()->attach($category1->id);

        // Create categories for second collection
        $category2 = Category::factory()->create([
            'name' => 'Collection 2 Category',
            'type' => CategoryType::ComponentType,
        ]);
        $anotherCollection->componentCategories()->attach($category2->id);

        // Fetch categories for first collection
        $response = $this->actingAs($this->user)
            ->getJson("/catalog/translations/categories?collection_id={$this->collection->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'categories')
            ->assertJsonPath('categories.0.original_name', 'Collection 1 Category');
    }
}
