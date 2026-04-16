<?php

declare(strict_types=1);

namespace Src\Application\Pricing\QueryHandlers;

use Illuminate\Support\Collection;
use Src\Application\Pricing\Data\PriceListData;
use Src\Application\Pricing\Data\WorkspaceData;
use Src\Application\Pricing\Queries\GetAllPriceListsQuery;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;

final readonly class GetAllPriceListsHandler
{
    public function __construct(
        private PriceListRepositoryInterface $priceListRepository,
    ) {}

    public function handle(GetAllPriceListsQuery $query): Collection
    {
        $priceLists = $this->priceListRepository->findAllWithWorkspace();

        return $priceLists
            ->filter(fn ($priceList) => $priceList->workspace !== null)
            ->values()
            ->map(function ($priceList) {
            $workspace = $priceList->workspace;

            // Handle price lists without workspace (default/legacy)
            if (! $workspace) {
                return new PriceListData(
                    id: $priceList->id,
                    name: $priceList->name,
                    currency: $priceList->currency,
                    workspace: new WorkspaceData(
                        id: 0,
                        name: 'Default',
                        country_code: 'DE',
                        country_name: 'Deutschland (Default)',
                    ),
                    prices_count: $priceList->prices_count ?? 0,
                    is_default: $priceList->is_default,
                    active: $priceList->active,
                );
            }

            return new PriceListData(
                id: $priceList->id,
                name: $priceList->name,
                currency: $priceList->currency,
                workspace: new WorkspaceData(
                    id: $workspace->id,
                    name: $workspace->name,
                    country_code: $workspace->country?->code ?? 'N/A',
                    country_name: $workspace->country?->name ?? $workspace->name,
                ),
                prices_count: $priceList->prices_count ?? 0,
                is_default: $priceList->is_default,
                active: $priceList->active,
            );
        });
    }
}
