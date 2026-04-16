<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Services;

use Illuminate\Support\Collection;
use Src\Application\Catalog\Data\AttributeFilterData;
use Src\Application\Catalog\Data\CatalogFiltersData;
use Src\Application\Catalog\Data\FilterGroupData;
use Src\Application\Catalog\Data\FilterOptionData;
use Src\Application\Catalog\Queries\GetCatalogFiltersQuery;
use Src\Application\Catalog\Queries\SearchProductsQuery;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Product;
use Src\Domain\Catalog\Enums\CategoryType;

final readonly class CatalogSearchService
{
    /**
     * Search products with dynamic filtering
     */
    public function search(SearchProductsQuery $query): Collection
    {
        $productsQuery = Product::query()
            ->with(['categories', 'collections', 'variants.attributeOptions.attribute', 'variants.uom']);

        // Active filter
        if ($query->activeOnly) {
            $productsQuery->where('active', true);
        }

        // Text search
        if ($query->searchTerm) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query->searchTerm}%")
                    ->orWhere('description', 'like', "%{$query->searchTerm}%")
                    ->orWhere('sku_prefix', 'like', "%{$query->searchTerm}%");
            });
        }

        // Category filter (AND logic between types, OR within type)
        if ($query->categoryIds && count($query->categoryIds) > 0) {
            $productsQuery->whereHas('categories', function ($q) use ($query) {
                $q->whereIn('categories.id', $query->categoryIds);
            });
        }

        // Collection filter
        if ($query->collectionIds && count($query->collectionIds) > 0) {
            $productsQuery->whereHas('collections', function ($q) use ($query) {
                $q->whereIn('collections.id', $query->collectionIds);
            });
        }

        // Attribute filters
        if ($query->attributeFilters && count($query->attributeFilters) > 0) {
            foreach ($query->attributeFilters as $attributeCode => $values) {
                if (empty($values)) {
                    continue;
                }

                $productsQuery->whereHas('variants.attributeOptions', function ($q) use ($attributeCode, $values) {
                    $q->whereHas('attribute', function ($attrQ) use ($attributeCode) {
                        $attrQ->where('code', $attributeCode);
                    })->whereIn('attribute_options.value', $values);
                });
            }
        }

        // Sorting
        $productsQuery->orderBy($query->sortBy, $query->sortDirection);

        // Pagination
        return $productsQuery
            ->skip(($query->page - 1) * $query->perPage)
            ->take($query->perPage)
            ->get();
    }

    /**
     * Get available filter options with counts based on current selection
     */
    public function getAvailableFilters(GetCatalogFiltersQuery $query): CatalogFiltersData
    {
        // Base query for counting products
        $baseQuery = Product::query()->where('active', true);

        // Apply current filters to base query
        if ($query->selectedCategoryIds && count($query->selectedCategoryIds) > 0) {
            $baseQuery->whereHas('categories', function ($q) use ($query) {
                $q->whereIn('categories.id', $query->selectedCategoryIds);
            });
        }

        if ($query->selectedCollectionIds && count($query->selectedCollectionIds) > 0) {
            $baseQuery->whereHas('collections', function ($q) use ($query) {
                $q->whereIn('collections.id', $query->selectedCollectionIds);
            });
        }

        // Get system categories with counts
        $systems = $this->getCategoryFilterGroup(CategoryType::GeneralCategory, $baseQuery);

        // Get component type categories with counts
        $componentTypes = $this->getCategoryFilterGroup(CategoryType::ComponentType, $baseQuery);

        // Get collections
        $collections = $this->getCollectionFilterGroup($baseQuery);

        // Get attribute filters with counts
        $attributes = $this->getAttributeFilters($baseQuery);

        return new CatalogFiltersData(
            systems: $systems,
            component_types: $componentTypes,
            collections: $collections,
            attributes: $attributes
        );
    }

    /**
     * Get category filter group with product counts
     */
    private function getCategoryFilterGroup(CategoryType $type, $baseQuery): array
    {
        $categories = Category::where('type', $type)
            ->where('active', true)
            ->orderBy('sort')
            ->get();

        $filterGroups = [];

        foreach ($categories as $category) {
            // Clone base query and add this category filter
            $count = (clone $baseQuery)
                ->whereHas('categories', function ($q) use ($category) {
                    $q->where('categories.id', $category->id);
                })
                ->count();

            if ($count > 0) {
                $filterGroups[] = new FilterGroupData(
                    id: $category->id,
                    name: $category->getLocalizedName(),
                    slug: $category->slug,
                    count: $count
                );
            }
        }

        return $filterGroups;
    }

    /**
     * Get collection filter group with product counts
     */
    private function getCollectionFilterGroup($baseQuery): array
    {
        $collections = \Src\Domain\Catalog\Entities\Collection::where('active', true)
            ->orderBy('sort')
            ->get();

        $filterGroups = [];

        foreach ($collections as $collection) {
            $count = (clone $baseQuery)
                ->whereHas('collections', function ($q) use ($collection) {
                    $q->where('collections.id', $collection->id);
                })
                ->count();

            if ($count > 0) {
                $filterGroups[] = new FilterGroupData(
                    id: $collection->id,
                    name: $collection->getLocalizedName(),
                    slug: $collection->slug,
                    count: $count
                );
            }
        }

        return $filterGroups;
    }

    /**
     * Get attribute filters with option counts
     */
    private function getAttributeFilters($baseQuery): array
    {
        $attributes = Attribute::where('active', true)
            ->where('filterable', true)
            ->with('options')
            ->get();

        $attributeFilters = [];

        foreach ($attributes as $attribute) {
            $options = [];

            foreach ($attribute->options as $option) {
                // Count products that have variants with this attribute option
                $count = (clone $baseQuery)
                    ->whereHas('variants.attributeOptions', function ($q) use ($option) {
                        $q->where('attribute_options.id', $option->id);
                    })
                    ->count();

                if ($count > 0) {
                    $options[] = new FilterOptionData(
                        value: $option->value,
                        label: $option->getLocalizedLabel(),
                        count: $count
                    );
                }
            }

            if (count($options) > 0) {
                $attributeFilters[] = new AttributeFilterData(
                    code: $attribute->code,
                    name: $attribute->getLocalizedName(),
                    options: $options
                );
            }
        }

        return $attributeFilters;
    }
}
