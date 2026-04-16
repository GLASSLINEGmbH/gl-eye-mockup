<?php

declare(strict_types=1);

namespace Src\Presentation\CatalogManagement\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Src\Application\Catalog\Services\CatalogBrowsingService;
use Src\Presentation\CatalogManagement\Resources\AttributeResource;
use Src\Presentation\CatalogManagement\Resources\CategoryResource;
use Src\Presentation\CatalogManagement\Resources\CollectionResource;
use Src\Presentation\CatalogManagement\Resources\ProductResource;

class CatalogController
{
    public function __construct(
        private readonly CatalogBrowsingService $catalogService,
        private readonly \Src\Application\Pricing\Services\PricingService $pricingService,
    ) {}

    /**
     * Display the catalog index with general categories
     */
    public function index(): Response
    {
        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($category) => (new CategoryResource($category))->resolve()),
            'selectedNode' => null,
        ]);
    }

    /**
     * Show systems for a general category
     */
    public function showGeneralCategory(int $id): Response
    {
        // Handle custom products category - show the custom products system
        if ($this->isCustomProductsGeneralCategory($id)) {
            return $this->showCustomProductsGeneralCategory($id);
        }

        $category = $this->catalogService->getCategory($id);
        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);
        $systems = $this->catalogService->getSystems($id);

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedGeneralCategory' => (new CategoryResource($category))->resolve(),
            'systems' => $systems->map(fn ($s) => (new CollectionResource($s))->resolve()),
            'selectedNode' => [
                'type' => 'general_category',
                'id' => $id,
            ],
        ]);
    }

    /**
     * Show the custom products general category with the single system
     */
    private function showCustomProductsGeneralCategory(int $id): Response
    {
        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);
        $generalCategory = $this->catalogService->getCustomProductsGeneralCategory($workspaceId);
        $system = $this->catalogService->getCustomProductsSystem($workspaceId);

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedGeneralCategory' => (new CategoryResource($generalCategory))->resolve(),
            'systems' => [(new CollectionResource($system))->resolve()],
            'selectedNode' => [
                'type' => 'general_category',
                'id' => $id,
            ],
        ]);
    }

    /**
     * Check if the given ID is the custom products general category
     */
    private function isCustomProductsGeneralCategory(int $id): bool
    {
        return $id === $this->catalogService->getCustomProductsGeneralCategoryId();
    }

    /**
     * Check if the given ID is the custom products system
     */
    private function isCustomProductsSystem(int $id): bool
    {
        return $id === $this->catalogService->getCustomProductsSystemId();
    }

    /**
     * Check if the given ID is the custom products category
     */
    private function isCustomProductsCategory(int $id): bool
    {
        return $id === $this->catalogService->getCustomProductsCategoryId();
    }

    /**
     * Show component types for a system
     */
    public function showSystem(int $id): Response
    {
        // Handle custom products system
        if ($this->isCustomProductsSystem($id)) {
            return $this->showCustomProductsSystem();
        }

        $system = $this->catalogService->getCollection($id);
        $categoryId = $system->category_id;

        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);
        $selectedCategory = $categoryId ? $this->catalogService->getCategory($categoryId) : null;

        // Filter systems by the category of the selected system
        $systems = $this->catalogService->getSystems($categoryId);
        $componentTypes = $this->catalogService->getComponentTypes($id);

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedGeneralCategory' => $selectedCategory ? (new CategoryResource($selectedCategory))->resolve() : null,
            'systems' => $systems->map(fn ($s) => (new CollectionResource($s))->resolve()),
            'selectedSystem' => (new CollectionResource($system))->resolve(),
            'componentTypes' => $componentTypes->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedNode' => [
                'type' => 'system',
                'id' => $id,
                'general_category_id' => $categoryId,
            ],
        ]);
    }

    /**
     * Show the custom products system (with single category)
     */
    private function showCustomProductsSystem(): Response
    {
        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);
        $generalCategory = $this->catalogService->getCustomProductsGeneralCategory($workspaceId);
        $system = $this->catalogService->getCustomProductsSystem($workspaceId);
        $category = $this->catalogService->getCustomProductsCategory($workspaceId);

        $systemResolved = (new CollectionResource($system))->resolve();
        $categoryResolved = (new CategoryResource($category))->resolve();

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedGeneralCategory' => (new CategoryResource($generalCategory))->resolve(),
            'systems' => [$systemResolved],
            'selectedSystem' => $systemResolved,
            'componentTypes' => [$categoryResolved],
            'selectedNode' => [
                'type' => 'system',
                'id' => $system->id,
                'general_category_id' => $generalCategory->id,
            ],
        ]);
    }

    /**
     * Show products for a category within a system
     */
    public function showCategory(int $systemId, int $categoryId): Response
    {
        // Handle custom products category
        if ($this->isCustomProductsSystem($systemId) && $this->isCustomProductsCategory($categoryId)) {
            return $this->showCustomProductsCategory();
        }

        $system = $this->catalogService->getCollection($systemId);
        $category = $this->catalogService->getCategory($categoryId);

        // Navigation context data
        $sysCatId = $system->category_id;
        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);
        $selectedGeneralCategory = $sysCatId ? $this->catalogService->getCategory($sysCatId) : null;
        $systems = $this->catalogService->getSystems($sysCatId);
        $componentTypes = $this->catalogService->getComponentTypes($systemId);

        // Product data
        $products = $this->catalogService->getProductsForCategory($systemId, $categoryId);
        $attributes = $this->catalogService->getFilterableAttributes();

        // Attach prices
        $variantIds = $products->pluck('variants')->flatten()->pluck('id')->toArray();
        $prices = $this->pricingService->getPricesForVariants($variantIds, $workspaceId);

        $products->each(function ($product) use ($prices) {
            if ($product->relationLoaded('variants')) {
                $product->variants->each(function ($variant) use ($prices) {
                    $price = $prices->get($variant->id);
                    if ($price) {
                        $variant->setRelation('resolved_price', $price);
                    }
                });
            }
        });

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedGeneralCategory' => $selectedGeneralCategory ? (new CategoryResource($selectedGeneralCategory))->resolve() : null,
            'systems' => $systems->map(fn ($s) => (new CollectionResource($s))->resolve()),
            'selectedSystem' => (new CollectionResource($system))->resolve(),
            'componentTypes' => $componentTypes->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedCategory' => (new CategoryResource($category))->resolve(),
            'loadedProducts' => ProductResource::collection($products)->resolve(),
            'availableAttributes' => AttributeResource::collection($attributes)->resolve(),
            'selectedNode' => [
                'type' => 'category',
                'id' => $categoryId,
                'system_id' => $systemId,
                'general_category_id' => $sysCatId,
            ],
        ]);
    }

    /**
     * Show custom products in catalog view
     */
    private function showCustomProductsCategory(): Response
    {
        $workspaceId = auth()->user()?->getActiveWorkspaceId();
        $generalCategories = $this->catalogService->getGeneralCategories($workspaceId);
        $generalCategory = $this->catalogService->getCustomProductsGeneralCategory($workspaceId);
        $system = $this->catalogService->getCustomProductsSystem($workspaceId);
        $category = $this->catalogService->getCustomProductsCategory($workspaceId);
        $customProductsData = $this->catalogService->getCustomProductsForCatalog($workspaceId);

        $systemResolved = (new CollectionResource($system))->resolve();
        $categoryResolved = (new CategoryResource($category))->resolve();

        // Format products to match ProductResource structure
        $loadedProducts = collect($customProductsData['products'])->map(function ($product) use ($category) {
            return [
                'id' => $product['custom_product_id'],
                'name' => $product['name'],
                'category_id' => $category->id,
                'variants' => [
                    [
                        'id' => $product['custom_product_id'],
                        'custom_product_id' => $product['custom_product_id'],
                        'is_custom' => true,
                        'sku' => $product['sku'],
                        'name' => $product['name'],
                        'image_path' => $product['image_path'],
                        'main_image_path' => $product['main_image_path'],
                        'uom' => $product['uom'],
                        'resolved_price' => $product['resolved_price'],
                        'selected_options' => $product['selected_options'],
                    ],
                ],
            ];
        });

        return Inertia::render('Catalog/Index', [
            'generalCategories' => $generalCategories->map(fn ($c) => (new CategoryResource($c))->resolve()),
            'selectedGeneralCategory' => (new CategoryResource($generalCategory))->resolve(),
            'systems' => [$systemResolved],
            'selectedSystem' => $systemResolved,
            'componentTypes' => [$categoryResolved],
            'selectedCategory' => $categoryResolved,
            'loadedProducts' => $loadedProducts,
            'availableAttributes' => [],
            'selectedNode' => [
                'type' => 'category',
                'id' => $category->id,
                'system_id' => $system->id,
                'general_category_id' => $generalCategory->id,
            ],
        ]);
    }
}
