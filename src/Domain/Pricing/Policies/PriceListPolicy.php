<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Policies;

use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Users\Entities\User;

class PriceListPolicy
{
    /**
     * Determine whether the user can view any price lists.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the price list.
     */
    public function view(User $user, PriceList $priceList): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create price lists.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Admin', 'Price Manager']);
    }

    /**
     * Determine whether the user can update the price list.
     */
    public function update(User $user, PriceList $priceList): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Admin', 'Price Manager']);
    }

    /**
     * Determine whether the user can delete the price list.
     */
    public function delete(User $user, PriceList $priceList): bool
    {
        if ($priceList->is_default) {
            return false;
        }

        return $user->hasAnyRole(['Super Admin', 'Admin']);
    }

    /**
     * Determine whether the user can restore the price list.
     */
    public function restore(User $user, PriceList $priceList): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the price list.
     */
    public function forceDelete(User $user, PriceList $priceList): bool
    {
        if ($priceList->is_default) {
            return false;
        }

        return $user->hasRole('Super Admin');
    }

    /**
     * Determine whether the user can manage pricing (general permission).
     * Used for route middleware.
     */
    public function managePricing(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Admin', 'Price Manager']);
    }

    /**
     * Determine whether the user can edit minimum prices.
     * Only Super Admin and Price Manager — not regular Admin.
     */
    public function editMinimumPrice(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Price Manager']);
    }
}
