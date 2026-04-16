<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Pricing\Entities\Price;

interface PriceRepositoryInterface
{
    public function findById(int $id): ?Price;

    public function findByPriceList(int $priceListId): Collection;

    /**
     * Find an active price for a variant considering price list, country, and currency.
     */
    public function findActivePrice(
        int $variantId,
        int $countryId,
        int $currencyId,
        ?int $priceListId = null
    ): ?Price;

    /**
     * Find a default price for a variant (no price list filter).
     */
    public function findDefaultPrice(
        int $variantId,
        int $countryId,
        int $currencyId
    ): ?Price;

    public function save(Price $price): void;

    public function delete(Price $price): void;
}
