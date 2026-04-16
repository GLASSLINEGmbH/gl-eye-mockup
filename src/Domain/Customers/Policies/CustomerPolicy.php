<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Users\Entities\User;

class CustomerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('customers.view-any');
    }

    public function view(User $user, Customer $customer): bool
    {
        if ($user->hasPermissionTo('customers.view-any')) {
            return true;
        }

        // Direct assignment check
        // Check if user is assigned to customer
        $isAssigned = $customer->assignments()
            ->where('assigned_user_id', $user->id)
            ->exists();

        if ($isAssigned) {
            return true;
        }

        // Territory check
        // Check if customer is in a region that the user handles
        $userRegions = $user->territories()->pluck('region_id');

        if ($userRegions->isEmpty()) {
            return false;
        }

        return $customer->addresses()
            ->where('is_default', true)
            ->whereIn('region_id', $userRegions)
            ->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('customers.create');
    }

    public function update(User $user, Customer $customer): bool
    {
        if ($user->hasPermissionTo('customers.update')) {
            return true;
        }

        // Allow update if assigned? Usually yes, similar to view.
        // For now, let's keep it strict or match view if standard.
        // Looking at routes, update uses 'can:customers.update'.
        // If we want detailed rights, we should use 'can:update,customer'.
        // But the current route uses 'can:customers.update' middleware which is a blanket permission.
        // I will keep this specific policy method aligned with the permission,
        // but typically update follows view rights + edit permission.

        return false;
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->hasPermissionTo('customers.delete');
    }
}
