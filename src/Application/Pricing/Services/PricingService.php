<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Services;

use Illuminate\Support\Collection;
use Src\Application\Pricing\CommandHandlers\CreatePriceListHandler;
use Src\Application\Pricing\CommandHandlers\DeletePriceListHandler;
use Src\Application\Pricing\CommandHandlers\UpdateCustomProductPriceHandler;
use Src\Application\Pricing\CommandHandlers\UpdatePriceHandler;
use Src\Application\Pricing\CommandHandlers\UpdatePriceListHandler;
use Src\Application\Pricing\Commands\CreatePriceListCommand;
use Src\Application\Pricing\Commands\DeletePriceListCommand;
use Src\Application\Pricing\Commands\UpdateCustomProductPriceCommand;
use Src\Application\Pricing\Commands\UpdatePriceCommand;
use Src\Application\Pricing\Commands\UpdatePriceListCommand;
use Src\Application\Pricing\Data\PriceListDetailData;
use Src\Application\Pricing\Queries\GetAllPriceListsQuery;
use Src\Application\Pricing\Queries\GetPriceListDetailQuery;
use Src\Application\Pricing\QueryHandlers\GetAllPriceListsHandler;
use Src\Application\Pricing\QueryHandlers\GetPriceListDetailHandler;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\Pricing\Entities\Price;
use Src\Domain\Pricing\Entities\PriceList;

class PricingService
{
    public function __construct(
        private readonly GetAllPriceListsHandler $getAllPriceListsHandler,
        private readonly GetPriceListDetailHandler $getPriceListDetailHandler,
        private readonly CreatePriceListHandler $createPriceListHandler,
        private readonly UpdatePriceListHandler $updatePriceListHandler,
        private readonly DeletePriceListHandler $deletePriceListHandler,
        private readonly UpdatePriceHandler $updatePriceHandler,
        private readonly UpdateCustomProductPriceHandler $updateCustomProductPriceHandler,
    ) {}

    /**
     * Get all price lists with workspace information
     */
    public function getAllPriceLists(): Collection
    {
        return $this->getAllPriceListsHandler->handle(
            new GetAllPriceListsQuery
        );
    }

    /**
     * Get detailed price list with all prices
     */
    public function getPriceListDetail(
        int $priceListId,
        ?int $systemId = null,
        ?int $categoryId = null,
        int $page = 1,
        int $perPage = 50
    ): PriceListDetailData {
        return $this->getPriceListDetailHandler->handle(
            new GetPriceListDetailQuery(
                priceListId: $priceListId,
                systemId: $systemId,
                categoryId: $categoryId,
                page: $page,
                perPage: $perPage,
            )
        );
    }

    /**
     * Update a price
     */
    public function updatePrice(
        int $priceId,
        ?float $amount = null,
        ?float $minimumPrice = null,
        ?bool $active = null
    ): Price {
        return $this->updatePriceHandler->handle(
            new UpdatePriceCommand(
                priceId: $priceId,
                amount: $amount,
                minimumPrice: $minimumPrice,
                active: $active,
            )
        );
    }

    /**
     * Update a custom product price
     */
    public function updateCustomProductPrice(
        int $customProductId,
        ?float $unitPrice = null,
        ?float $minimumPrice = null,
        ?bool $active = null
    ): CustomProduct {
        return $this->updateCustomProductPriceHandler->handle(
            new UpdateCustomProductPriceCommand(
                customProductId: $customProductId,
                unitPrice: $unitPrice,
                minimumPrice: $minimumPrice,
                active: $active,
            )
        );
    }

    /**
     * Create a new price list
     */
    public function createPriceList(
        int $workspaceId,
        string $name,
        string $currency,
        bool $isDefault = false,
        bool $active = true
    ): PriceList {
        return $this->createPriceListHandler->handle(
            new CreatePriceListCommand(
                workspace_id: $workspaceId,
                name: $name,
                currency: $currency,
                is_default: $isDefault,
                active: $active,
            )
        );
    }

    /**
     * Update an existing price list
     */
    public function updatePriceList(
        int $priceListId,
        int $workspaceId,
        string $name,
        string $currency,
        bool $isDefault,
        bool $active
    ): PriceList {
        return $this->updatePriceListHandler->handle(
            new UpdatePriceListCommand(
                priceListId: $priceListId,
                workspace_id: $workspaceId,
                name: $name,
                currency: $currency,
                is_default: $isDefault,
                active: $active,
            )
        );
    }

    /**
     * Delete a price list
     */
    public function deletePriceList(int $priceListId): void
    {
        $this->deletePriceListHandler->handle(
            new DeletePriceListCommand($priceListId)
        );
    }

    /**
     * Ensure default price list exists (legacy method)
     */
    public function ensureDefaultPriceList(): PriceList
    {
        return PriceList::firstOrCreate(
            ['is_default' => true],
            [
                'name' => 'Deutschland (Standard)',
                'currency' => 'EUR',
                'active' => true,
                'workspace_id' => null,
            ]
        );
    }

    /**
     * Store or update a price for a variant (legacy method)
     */
    public function storePrice(int $priceListId, int $variantId, float $amount, ?int $uomId = null, int $minQuantity = 1): Price
    {
        return Price::updateOrCreate(
            [
                'price_list_id' => $priceListId,
                'variant_id' => $variantId,
                'min_quantity' => $minQuantity,
            ],
            [
                'amount' => $amount,
                'uom_id' => $uomId,
            ]
        );
    }

    /**
     * Get prices for variants, considering workspace context.
     * Fallback to default price list if workspace price is missing.
     * Returns a collection keyed by variant_id.
     */
    public function getPricesForVariants(array $variantIds, ?int $workspaceId = null): Collection
    {
        // 1. Get Workspace Price List ID if exists
        $workspacePriceList = null;
        if ($workspaceId) {
            $workspacePriceList = PriceList::where('workspace_id', $workspaceId)
                ->where('active', true)
                ->first();
        }

        $defaultPriceList = PriceList::default()->first();

        // 2. Fetch Prices
        $query = Price::whereIn('variant_id', $variantIds)
            ->with(['uom', 'priceList']);

        $priceListIds = [];
        if ($defaultPriceList) {
            $priceListIds[] = $defaultPriceList->id;
        }
        if ($workspacePriceList) {
            $priceListIds[] = $workspacePriceList->id;
        }

        if (empty($priceListIds)) {
            return collect();
        }

        $prices = $query->whereIn('price_list_id', $priceListIds)->get();

        // 3. Resolve Priorities (Workspace > Default)
        // Group by variant_id
        return $prices->groupBy('variant_id')->map(function ($variantPrices) use ($workspacePriceList) {
            // Prefer workspace price list
            if ($workspacePriceList) {
                $p = $variantPrices->firstWhere('price_list_id', $workspacePriceList->id);
                if ($p) {
                    return $p;
                }
            }

            // Fallback to default
            return $variantPrices->first(fn ($p) => $p->priceList->is_default);
        });
    }
}
