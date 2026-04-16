<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Catalog\Enums\CollectionType;

/**
 * Seeds the "Custom Products" (Eigene Produkte) navigation structure.
 * This creates real database entries for:
 * - General Category: Eigene Produkte
 * - System: Eigene Produkte
 * - Component Type: Eigene Produkte
 *
 * Custom products from each workspace will be displayed under this structure.
 */
final class CustomProductsCatalogSeeder extends Seeder
{
    public const CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG = 'custom-products';

    public const CUSTOM_PRODUCTS_SYSTEM_SLUG = 'custom-products-system';

    public const CUSTOM_PRODUCTS_CATEGORY_SLUG = 'custom-products-category';

    private const LOCALES = ['de', 'en', 'cs', 'fr', 'it', 'ka', 'ro', 'bg', 'pl', 'ru', 'sr'];

    public function run(): void
    {
        $this->command?->info('Seeding Custom Products catalog structure...');

        // 1. Create General Category
        $generalCategory = $this->seedGeneralCategory();

        // 2. Create System linked to the general category
        $system = $this->seedSystem($generalCategory);

        // 3. Create Component Type category and link to system
        $componentType = $this->seedComponentType();
        $this->linkComponentTypeToSystem($componentType, $system);

        $this->command?->info('✓ Custom Products catalog structure seeded!');
    }

    private function seedGeneralCategory(): Category
    {
        $translations = $this->buildTranslations(
            'Zusatzprodukte',
            [
                'en' => 'Additional Products',
                'cs' => 'Doplňkové produkty',
                'fr' => 'Produits supplémentaires',
                'it' => 'Prodotti aggiuntivi',
                'ka' => 'დამატებითი პროდუქტები',
                'ro' => 'Produse suplimentare',
                'bg' => 'Допълнителни продукти',
                'pl' => 'Produkty dodatkowe',
                'ru' => 'Дополнительные продукты',
                'sr' => 'Dodatni proizvodi',
            ],
            'Workspace-specific additional products'
        );

        $category = Category::firstOrNew(['slug' => self::CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG]);
        $category->fill([
            'name' => 'Additional Products',
            'slug' => self::CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG,
            'type' => CategoryType::GeneralCategory,
            'sort' => 9999, // Always at the end
            'active' => true,
            'translations' => $translations,
        ]);
        $category->save();

        $this->command?->info("  ✓ General Category: Additional Products (ID: {$category->id})");

        return $category;
    }

    private function seedSystem(Category $generalCategory): Collection
    {
        $translations = $this->buildTranslations(
            'Zusatzartikel',
            [
                'en' => 'Additional Items',
                'cs' => 'Doplňkové položky',
                'fr' => 'Articles supplémentaires',
                'it' => 'Articoli aggiuntivi',
                'ka' => 'დამატებითი ნივთები',
                'ro' => 'Articole suplimentare',
                'bg' => 'Допълнителни артикули',
                'pl' => 'Dodatkowe artykuły',
                'ru' => 'Дополнительные товары',
                'sr' => 'Dodatne stavke',
            ],
            'Additional items system'
        );

        $system = Collection::firstOrNew(['slug' => self::CUSTOM_PRODUCTS_SYSTEM_SLUG]);
        $system->fill([
            'name' => 'Additional Items',
            'slug' => self::CUSTOM_PRODUCTS_SYSTEM_SLUG,
            'type' => CollectionType::System,
            'category_id' => $generalCategory->id,
            'sort' => 10,
            'active' => true,
            'translations' => $translations,
        ]);
        $system->save();

        $this->command?->info("  ✓ System: Additional Items (ID: {$system->id})");

        return $system;
    }

    private function seedComponentType(): Category
    {
        $translations = $this->buildTranslations(
            'Produkte',
            [
                'en' => 'Products',
                'cs' => 'Produkty',
                'fr' => 'Produits',
                'it' => 'Prodotti',
                'ka' => 'პროდუქტები',
                'ro' => 'Produse',
                'bg' => 'Продукти',
                'pl' => 'Produkty',
                'ru' => 'Продукты',
                'sr' => 'Proizvodi',
            ],
            'Additional products category'
        );

        $category = Category::firstOrNew(['slug' => self::CUSTOM_PRODUCTS_CATEGORY_SLUG]);
        $category->fill([
            'name' => 'Products',
            'slug' => self::CUSTOM_PRODUCTS_CATEGORY_SLUG,
            'type' => CategoryType::ComponentType,
            'sort' => 10,
            'active' => true,
            'translations' => $translations,
        ]);
        $category->save();

        $this->command?->info("  ✓ Component Type: Products (ID: {$category->id})");

        return $category;
    }

    private function linkComponentTypeToSystem(Category $componentType, Collection $system): void
    {
        // Check if relationship already exists
        if (! $system->componentCategories()->where('categories.id', $componentType->id)->exists()) {
            $system->componentCategories()->attach($componentType->id, ['sort' => 10]);
            $this->command?->info('  ✓ Linked Component Type to System');
        } else {
            $this->command?->info('  ✓ Component Type already linked to System');
        }
    }

    private function buildTranslations(string $germanName, array $overrides, string $description = ''): array
    {
        $translations = [];

        foreach (self::LOCALES as $locale) {
            $name = $locale === 'de' ? $germanName : ($overrides[$locale] ?? $germanName);
            $translations[$locale] = [
                'name' => $name,
                'description' => $description,
            ];
        }

        return $translations;
    }
}
