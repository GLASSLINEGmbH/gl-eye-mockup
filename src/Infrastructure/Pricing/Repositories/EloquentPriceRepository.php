<?php

declare(strict_types=1);

namespace Src\Infrastructure\Pricing\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Pricing\Entities\Price;
use Src\Domain\Pricing\Repositories\PriceRepositoryInterface;

final class EloquentPriceRepository implements PriceRepositoryInterface
{
    public function findById(int $id): ?Price
    {
        return Price::find($id);
    }

    public function findByPriceList(int $priceListId): Collection
    {
        return Price::where('price_list_id', $priceListId)
            ->with([
                'variant.product.categories' => function ($query) {
                    $query->wherePivot('is_primary', true);
                },
                'variant.images',
                'uom',
            ])
            ->get();
    }

    public function findActivePrice(
        int $variantId,
        int $countryId,
        int $currencyId,
        ?int $priceListId = null
    ): ?Price {
        $query = Price::where('variant_id', $variantId)
            ->where('active', true);

        if ($priceListId !== null) {
            $query->where('price_list_id', $priceListId);
        }

        return $query->first();
    }

    public function findDefaultPrice(
        int $variantId,
        int $countryId,
        int $currencyId
    ): ?Price {
        // For now, just find any active price for the variant
        // TODO: Add country/currency filtering when migration is run
        return Price::where('variant_id', $variantId)
            ->where('active', true)
            ->first();
    }

    public function save(Price $price): void
    {
        $price->save();
    }

    public function delete(Price $price): void
    {
        $price->delete();
    }
}
