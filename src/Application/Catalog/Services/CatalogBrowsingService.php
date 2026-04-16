<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Services;

use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection as CatalogCollection;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Catalog\Enums\CollectionType;
use Src\Domain\Catalog\Seeders\CustomProductsCatalogSeeder;
use Src\Domain\CustomProduct\Entities\CustomProduct;

final readonly class CatalogBrowsingService
{
    public function __construct(
        private \Src\Application\Pricing\Services\PricingService $pricingService
    ) {}

    /**
     * Get all general categories (top-level system categories)
     * Includes the "Custom Products" category with workspace-specific variant count.
     */
    public function getGeneralCategories(?int $workspaceId = null): Collection
    {
        $categories = Category::where('type', CategoryType::GeneralCategory)
            ->withCount('collections')
            ->orderBy('sort')
            ->get();

        // Update the custom products category with workspace-specific variant count
        if ($workspaceId) {
            $customProductsCount = CustomProduct::withoutGlobalScopes()
                ->where('workspace_id', $workspaceId)
                ->active()
                ->count();

            // Find and update the custom products category with workspace-specific count
            $categories->each(function ($category) use ($customProductsCount) {
                if ($category->slug === CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG) {
                    $category->setAttribute('variants_count', $customProductsCount);
                }
            });
        }

        return $categories;
    }

    /**
     * Get a single category by ID
     */
    public function getCategory(int $id): Category
    {
        return Category::findOrFail($id);
    }

    /**
     * Get systems (collections) for browsing
     * Filtered by general category if provided
     */
    public function getSystems(?int $generalCategoryId = null): Collection
    {
        $query = CatalogCollection::where('type', CollectionType::System)
            ->orderBy('sort');

        if ($generalCategoryId) {
            $query->where('category_id', $generalCategoryId);
        }

        return $query->withCount('variants')->get();
    }

    /**
     * Get a single collection by ID
     */
    public function getCollection(int $id): CatalogCollection
    {
        return CatalogCollection::withCount('variants')->findOrFail($id);
    }

    /**
     * Get component types (component categories) for a system
     * Filtered by collection/system if provided
     * Includes variant count for the selected system
     */
    public function getComponentTypes(?int $systemId = null): Collection
    {
        $query = Category::where('type', CategoryType::ComponentType)
            ->orderBy('sort');

        // Filter by system using the many-to-many relationship
        if ($systemId) {
            $query->whereHas('componentCollections', function ($q) use ($systemId) {
                $q->where('collections.id', $systemId);
            });

            // Count variants for this category filtered by the selected system
            // Variants belong to products, and products belong to categories through category_product
            // We need to count variants where:
            // 1. The variant's collection_id = systemId
            // 2. The variant's product belongs to this category
            // 3. The product also belongs to this system (collection_id = systemId)
            $query->selectRaw('categories.*, (
                SELECT COUNT(DISTINCT pv.id)
                FROM product_variants pv
                INNER JOIN category_product cp ON cp.product_id = pv.product_id
                INNER JOIN products p ON p.id = pv.product_id
                WHERE cp.category_id = categories.id
                AND pv.collection_id = ?
                AND p.collection_id = ?
            ) as variants_count', [$systemId, $systemId]);
        }

        return $query->get();
    }

    /**
     * Get products for a specific category within a system.
     * Eager loads variants filtered by the system ID.
     */
    public function getProductsForCategory(int $systemId, int $categoryId): Collection
    {
        return \Src\Domain\Catalog\Entities\Product::query()
            ->where('collection_id', $systemId)
            ->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            })
            ->with(['variants' => function ($q) use ($systemId) {
                $q->where('collection_id', $systemId)
                    ->where('active', true)
                    ->with(['uom', 'attributeOptions.attribute'])
                    ->orderBy('sort');
            }])
            ->with(['categories']) // Optional: if we need product's categories
            ->get();
    }

    /**
     * Get all filterable attributes
     */
    public function getFilterableAttributes(): Collection
    {
        return \Src\Domain\Catalog\Entities\Attribute::where('filterable', true)
            ->where('active', true)
            ->get();
    }

    /**
     * Get active variants for a specific system (collection).
     * Eager loads necessary relationships for display.
     */
    public function getVariantsForSystem(int $systemId): Collection
    {
        return \Src\Domain\Catalog\Entities\ProductVariant::query()
            ->where('collection_id', $systemId)
            ->active()
            ->with(['product', 'uom', 'images'])
            ->orderBy('sort')
            ->get();
    }

    /**
     * Get system categories populated with variants for offer selection.
     * This mimics the old 'systemCategories' structure where categories contain a list of 'products' (variants).
     * Optimized to reduce memory usage by only loading active variants and using efficient eager loading.
     */
    public function getSystemCategoriesWithVariants(int $systemId, ?int $workspaceId = null): array
    {
        // 1. Get categories for this system
        $categories = $this->getComponentTypes($systemId);
        $categoryIds = $categories->pluck('id')->toArray();

        if (empty($categoryIds)) {
            return ['categories' => $categories];
        }

        // 2. Load all active variants for this system in a single optimized query
        // This is much more memory-efficient than loading per category in a loop
        $allVariants = \Src\Domain\Catalog\Entities\ProductVariant::query()
            ->where('collection_id', $systemId)
            ->active() // Only load active variants to reduce memory usage
            ->whereHas('product.categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            })
            ->with([
                'product' => function ($q) {
                    // Only load essential product data and eager load categories
                    $q->select(['id', 'name', 'translations', 'collection_id'])
                        ->with(['categories' => function ($q) {
                            $q->select(['categories.id', 'categories.name', 'categories.slug']);
                        }]);
                },
                'uom' => function ($q) {
                    // Only load essential UOM data (name is in translations JSON column, not a separate column)
                    $q->select(['id', 'code', 'symbol', 'translations']);
                },
                'images' => function ($q) {
                    // Limit images to reduce memory - only load first image per variant
                    // Note: product_images uses polymorphic relationship (imageable_id, imageable_type)
                    $q->select(['id', 'imageable_id', 'imageable_type', 'path', 'sort', 'type'])
                        ->orderBy('sort')
                        ->limit(1);
                },
                'attributeOptions.attribute' => function ($q) {
                    // Only load essential attribute data
                    $q->select(['id', 'name', 'code', 'type']);
                },
            ])
            ->orderBy('sort')
            ->get();

        // 3. Group variants by category for efficient assignment
        $variantsByCategory = [];
        foreach ($allVariants as $variant) {
            // Get category IDs from the product's categories
            $variantCategoryIds = $variant->product->categories->pluck('id')->toArray();
            foreach ($variantCategoryIds as $catId) {
                if (in_array($catId, $categoryIds)) {
                    if (! isset($variantsByCategory[$catId])) {
                        $variantsByCategory[$catId] = collect();
                    }
                    $variantsByCategory[$catId]->push($variant);
                }
            }
        }

        // 4. Attach variants to their categories
        $categories->each(function ($category) use ($variantsByCategory) {
            $variants = $variantsByCategory[$category->id] ?? collect();
            $category->setRelation('products', $variants);
        });

        // 5. Load prices for all variants in chunks to avoid memory issues
        $allVariantIds = $allVariants->pluck('id')->toArray();
        if (! empty($allVariantIds)) {
            // Process prices in chunks of 1000 to avoid memory exhaustion
            $chunkSize = 1000;
            $priceChunks = array_chunk($allVariantIds, $chunkSize);
            $priceMap = [];

            foreach ($priceChunks as $chunk) {
                $chunkPrices = $this->pricingService->getPricesForVariants($chunk, $workspaceId);
                // The Collection is already keyed by variant_id, so merge directly
                foreach ($chunkPrices as $variantId => $price) {
                    $priceMap[$variantId] = $price;
                }
            }

            // Attach prices to variants
            foreach ($allVariants as $variant) {
                if (isset($priceMap[$variant->id])) {
                    $variant->setRelation('resolved_price', $priceMap[$variant->id]);
                    // Also set as property for easier frontend access if needed
                    $variant->resolved_price = $priceMap[$variant->id];
                }
            }
        }

        // 6. Always add custom products category for the workspace
        if ($workspaceId) {
            $customCategory = $this->buildCustomProductsCategory($workspaceId);
            $categories->push($customCategory);
        }

        return ['categories' => $categories];
    }

    /**
     * Get custom products for a workspace formatted for catalog display.
     * Returns products structured as variants for compatibility with the catalog UI.
     */
    public function getCustomProductsForCatalog(int $workspaceId): array
    {
        $customProducts = CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->with(['uom', 'attributeOptions.attribute'])
            ->orderBy('name')
            ->get();

        // Get the real category ID for custom products
        $categoryId = $this->getCustomProductsCategoryId();

        // Transform to variant-like structure for catalog display
        $products = $customProducts->map(function (CustomProduct $cp) use ($categoryId) {
            // Build selected_options for attribute display (matching ProductVariant structure)
            // Flatten translations from { de: { name: 'X' } } to { de: 'X' } for frontend compatibility
            $selectedOptions = $cp->attributeOptions->map(function ($opt) {
                $translations = $opt->attribute->translations ?? [];
                $flatName = [
                    'de' => $translations['de']['name'] ?? $opt->attribute->name,
                    'en' => $translations['en']['name'] ?? $opt->attribute->name,
                    'pl' => $translations['pl']['name'] ?? $opt->attribute->name,
                ];

                return [
                    'attribute_code' => $opt->attribute->code,
                    'attribute_name' => $flatName,
                    'value' => $opt->value,
                    'label' => $opt->getLocalizedLabel(),
                    'unit' => $opt->attribute->unit,
                    'filterable' => $opt->attribute->filterable ?? false,
                ];
            })->toArray();

            return [
                'id' => $cp->id,
                'custom_product_id' => $cp->id,
                'is_custom' => true,
                'sku' => $cp->sku ?? '',
                'name' => [
                    'de' => $cp->getLocalizedName('de'),
                    'en' => $cp->getLocalizedName('en'),
                    'pl' => $cp->getLocalizedName('pl'),
                ],
                'translations' => $cp->translations,
                'description' => $cp->description,
                'image_path' => $cp->image_path,
                'main_image_path' => $cp->image_path,
                'unit_price' => (float) $cp->unit_price,
                'uom' => $cp->uom ? [
                    'id' => $cp->uom->id,
                    'code' => $cp->uom->code,
                    'symbol' => $cp->uom->symbol,
                    'translations' => $cp->uom->translations,
                ] : null,
                'resolved_price' => [
                    'unit_price' => (float) $cp->unit_price,
                    'amount' => (float) $cp->unit_price,
                ],
                'selected_options' => $selectedOptions,
                'category_id' => $categoryId,
            ];
        });

        return [
            'products' => $products,
            'count' => $customProducts->count(),
        ];
    }

    /**
     * Get the custom products general category from the database.
     * Adds workspace-specific variant count.
     */
    public function getCustomProductsGeneralCategory(int $workspaceId): Category
    {
        $category = Category::where('slug', CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG)
            ->withCount('collections')
            ->firstOrFail();

        $customProductsCount = CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->count();

        $category->setAttribute('variants_count', $customProductsCount);

        return $category;
    }

    /**
     * Get the custom products system from the database.
     * Adds workspace-specific variant count.
     */
    public function getCustomProductsSystem(int $workspaceId): CatalogCollection
    {
        $system = CatalogCollection::where('slug', CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_SYSTEM_SLUG)
            ->firstOrFail();

        $customProductsCount = CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->count();

        $system->setAttribute('variants_count', $customProductsCount);

        return $system;
    }

    /**
     * Get the custom products component type category from the database.
     * Adds workspace-specific variant count.
     */
    public function getCustomProductsCategory(int $workspaceId): Category
    {
        $category = Category::where('slug', CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_CATEGORY_SLUG)
            ->firstOrFail();

        $customProductsCount = CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->count();

        $category->setAttribute('variants_count', $customProductsCount);

        return $category;
    }

    /**
     * Get the custom products category ID for catalog display.
     */
    public function getCustomProductsCategoryId(): int
    {
        return Category::where('slug', CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_CATEGORY_SLUG)
            ->value('id');
    }

    /**
     * Get the custom products system ID for catalog display.
     */
    public function getCustomProductsSystemId(): int
    {
        return CatalogCollection::where('slug', CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_SYSTEM_SLUG)
            ->value('id');
    }

    /**
     * Get the custom products general category ID for catalog display.
     */
    public function getCustomProductsGeneralCategoryId(): int
    {
        return Category::where('slug', CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG)
            ->value('id');
    }

    /**
     * Build a virtual "Custom Products" category for workspace-specific products.
     * Always returns the category so users can create their first custom product.
     */
    private function buildCustomProductsCategory(int $workspaceId): object
    {
        $customProducts = CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->with(['uom', 'attributeOptions.attribute'])
            ->orderBy('name')
            ->get();

        // Transform custom products to match the variant structure expected by frontend
        $products = $customProducts->map(function (CustomProduct $cp) {
            // Build category_attributes in the format expected by ProductPickerSheet
            // This matches the table-style display used by regular products
            $categoryAttributes = $cp->attributeOptions->map(function ($opt) {
                // Extract flat name structure from nested translations
                $translations = $opt->attribute->translations ?? [];
                $flatName = [
                    'de' => $translations['de']['name'] ?? $opt->attribute->name,
                    'en' => $translations['en']['name'] ?? $opt->attribute->name,
                    'pl' => $translations['pl']['name'] ?? $opt->attribute->name,
                ];

                return [
                    'code' => $opt->attribute->code,
                    'name' => $flatName,
                    'value_default' => $opt->getLocalizedLabel(),
                    'unit' => $opt->attribute->unit,
                    'visible' => true,
                ];
            })->toArray();

            return (object) [
                'id' => 'custom_'.$cp->id,
                'custom_product_id' => $cp->id,
                'is_custom' => true,
                'sku' => $cp->sku,
                'name' => [
                    'de' => $cp->getLocalizedName('de'),
                    'en' => $cp->getLocalizedName('en'),
                    'pl' => $cp->getLocalizedName('pl'),
                ],
                'translations' => $cp->translations,
                'image_path' => $cp->image_path,
                'unit_price' => (float) $cp->unit_price,
                'uom' => $cp->uom ? (object) [
                    'id' => $cp->uom->id,
                    'code' => $cp->uom->code,
                    'symbol' => $cp->uom->symbol,
                    'translations' => $cp->uom->translations,
                ] : null,
                'price' => (object) [
                    'unit_price' => (float) $cp->unit_price,
                    'amount' => (float) $cp->unit_price,
                ],
                'attribute_options' => [],
                'category_attributes' => $categoryAttributes,
            ];
        });

        return (object) [
            'id' => 'custom',
            'name' => ['de' => 'Eigene Produkte', 'en' => 'Custom Products', 'pl' => 'Produkty niestandardowe'],
            'slug' => 'custom-products',
            'type' => 'virtual',
            'is_virtual' => true,
            'translations' => [
                'de' => ['name' => 'Eigene Produkte'],
                'en' => ['name' => 'Custom Products'],
                'pl' => ['name' => 'Produkty niestandardowe'],
            ],
            'image_path' => null,
            'products' => $products,
            'variants_count' => $customProducts->count(),
        ];
    }
}
