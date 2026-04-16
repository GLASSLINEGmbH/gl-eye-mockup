<?php

declare(strict_types=1);

namespace Src\Application\Pricing\QueryHandlers;

use Src\Application\Pricing\Data\CategoryData;
use Src\Application\Pricing\Data\CustomProductPriceData;
use Src\Application\Pricing\Data\PriceData;
use Src\Application\Pricing\Data\PriceListDetailData;
use Src\Application\Pricing\Data\ProductData;
use Src\Application\Pricing\Data\UomData;
use Src\Application\Pricing\Data\VariantData;
use Src\Application\Pricing\Data\WorkspaceData;
use Src\Application\Pricing\Queries\GetPriceListDetailQuery;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;
use Src\Domain\Pricing\Repositories\PriceRepositoryInterface;

final readonly class GetPriceListDetailHandler
{
    public function __construct(
        private PriceListRepositoryInterface $priceListRepository,
        private PriceRepositoryInterface $priceRepository,
    ) {}

    public function handle(GetPriceListDetailQuery $query): PriceListDetailData
    {
        $priceList = $this->priceListRepository->findById($query->priceListId);

        if (! $priceList) {
            throw new \RuntimeException("Price list not found: {$query->priceListId}");
        }

        // Load relationships
        $priceList->load(['workspace.country']);

        // Build query for prices with filtering
        $pricesQuery = \Src\Domain\Pricing\Entities\Price::where('price_list_id', $priceList->id)
            ->with([
                'variant.product.categories' => function ($q) {
                    $q->wherePivot('is_primary', true);
                },
                'variant.images',
                'uom',
            ]);

        // Filter by system (collection_id on variant)
        if ($query->systemId) {
            $pricesQuery->whereHas('variant', function ($q) use ($query) {
                $q->where('collection_id', $query->systemId);
            });
        }

        // Filter by category (through product)
        if ($query->categoryId) {
            $pricesQuery->whereHas('variant.product.categories', function ($q) use ($query) {
                $q->where('categories.id', $query->categoryId);
            });
        }

        // Get total count before pagination
        $total = $pricesQuery->count();

        // Apply pagination
        $prices = $pricesQuery
            ->skip(($query->page - 1) * $query->perPage)
            ->take($query->perPage)
            ->get();

        $workspace = $priceList->workspace;

        // Transform prices to DTOs
        $pricesData = $prices->map(function ($price) {
            $variant = $price->variant;
            $product = $variant->product;
            $category = $product->categories->first(); // Get primary category

            return new PriceData(
                id: $price->id,
                variant_id: $price->variant_id,
                amount: (string) $price->amount,
                minimum_price: $price->minimum_price !== null ? (string) $price->minimum_price : null,
                min_quantity: $price->min_quantity,
                active: $price->active ?? true,
                variant: new VariantData(
                    id: $variant->id,
                    sku: $variant->sku,
                    name: $variant->name,
                    image_url: $variant->images->first()?->url,
                    product: new ProductData(
                        id: $product->id,
                        name: $product->name,
                        category: $category ? new CategoryData(
                            id: $category->id,
                            name: $category->name,
                        ) : new CategoryData(id: 0, name: 'N/A'),
                    ),
                ),
                uom: $price->uom ? new UomData(
                    id: $price->uom->id,
                    code: $price->uom->code,
                    name: $price->uom->name,
                ) : null,
            );
        });

        // Query custom products for this workspace
        $customProductsData = $this->getCustomProductsForWorkspace($workspace?->id);

        // Handle price lists without workspace (default/legacy)
        if (! $workspace) {
            return new PriceListDetailData(
                id: $priceList->id,
                name: $priceList->name,
                currency: $priceList->currency,
                workspace: new WorkspaceData(
                    id: 0,
                    name: 'Default',
                    country_code: 'DE',
                    country_name: 'Deutschland (Default)',
                ),
                is_default: $priceList->is_default,
                active: $priceList->active,
                prices: $pricesData,
                customProducts: $customProductsData,
                pagination: [
                    'current_page' => $query->page,
                    'total_pages' => (int) ceil($total / $query->perPage),
                    'total' => $total,
                    'per_page' => $query->perPage,
                ],
            );
        }

        return new PriceListDetailData(
            id: $priceList->id,
            name: $priceList->name,
            currency: $priceList->currency,
            workspace: new WorkspaceData(
                id: $workspace->id,
                name: $workspace->name,
                country_code: $workspace->country?->code ?? 'N/A',
                country_name: $workspace->country?->name ?? $workspace->name,
            ),
            is_default: $priceList->is_default,
            active: $priceList->active,
            prices: $pricesData,
            customProducts: $customProductsData,
            pagination: [
                'current_page' => $query->page,
                'total_pages' => (int) ceil($total / $query->perPage),
                'total' => $total,
                'per_page' => $query->perPage,
            ],
        );
    }

    private function getCustomProductsForWorkspace(?int $workspaceId): \Illuminate\Support\Collection
    {
        if (! $workspaceId) {
            return collect();
        }

        return CustomProduct::where('workspace_id', $workspaceId)
            ->with('uom')
            ->orderBy('name')
            ->get()
            ->map(function ($customProduct) {
                return new CustomProductPriceData(
                    id: $customProduct->id,
                    name: $customProduct->getLocalizedName(),
                    sku: $customProduct->sku,
                    unit_price: (string) $customProduct->unit_price,
                    minimum_price: $customProduct->minimum_price !== null ? (string) $customProduct->minimum_price : null,
                    image_url: $customProduct->image_path,
                    active: $customProduct->active,
                    uom: $customProduct->uom ? new UomData(
                        id: $customProduct->uom->id,
                        code: $customProduct->uom->code,
                        name: $customProduct->uom->name,
                    ) : null,
                );
            });
    }
}
