<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Observers;

use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\CustomerAddress;

final class CustomerAddressObserver
{
    public function __construct(
        private \Src\Domain\Geo\Services\RegionAssignmentDomainService $regionService
    ) {}

    /**
     * Handle the CustomerAddress "saving" event.
     */
    public function saving(CustomerAddress $customerAddress): void
    {
        // If postal code or country changed, re-assign region
        if ($customerAddress->isDirty(['postal_code', 'country_id', 'street', 'city'])) {
            // Pass Postal Code (and Country ID) to Service
            $customerAddress->region_id = $this->regionService->determineRegionId(
                (int) $customerAddress->country_id,
                $customerAddress->postal_code
            );
        }
    }

    /**
     * Handle "saved" event to sync pivot on Customer model if this is default address.
     */
    public function saved(CustomerAddress $customerAddress): void
    {
        if ($customerAddress->is_default && $customerAddress->region_id) {
            DB::table('customer_regions')->updateOrInsert(
                ['customer_id' => $customerAddress->customer_id],
                [
                    'region_id' => $customerAddress->region_id,
                    'updated_at' => now(),
                    // assigned_at only on insert? For simplicity, update it or keep it.
                    // If we use updateOrInsert without 'assigned_at' in the values update logic, it keeps old value?
                    // updateOrInsert(attributes, values). Values are updated.
                    // We want to update region.
                    'assigned_at' => DB::raw('IFNULL(assigned_at, NOW())'),
                ]
            );
        }
    }
}
