<?php

declare(strict_types=1);

namespace Src\Application\Geo\Services;

use Src\Domain\Geo\Entities\Postleitzahl;
use Src\Domain\Geo\Entities\Region;

class RegionAssignmentService
{
    /**
     * Find the appropriate region for a given postal code and country.
     *
     * @param  string  $postalCode  The postal code to match
     * @param  int  $countryId  The country ID
     * @return int|null The region ID if found, null otherwise
     */
    public function findRegionByPostalCode(string $postalCode, int $countryId): ?int
    {
        // Clean the postal code (remove spaces, convert to uppercase)
        $cleanedPostalCode = strtoupper(str_replace(' ', '', trim($postalCode)));

        // For German postal codes, extract just the numeric part (first 5 digits)
        if (preg_match('/^(\d{5})/', $cleanedPostalCode, $matches)) {
            $numericCode = $matches[1];

            // Find matching postal code range
            $postalCodeRange = Postleitzahl::whereHas('region', function ($query) use ($countryId) {
                $query->where('country_id', $countryId);
            })
                ->where('start_code', '<=', $numericCode)
                ->where('end_code', '>=', $numericCode)
                ->first();

            if ($postalCodeRange) {
                return $postalCodeRange->region_id;
            }
        }

        // If no postal code match, return the default region for the country
        // (the first region for that country, or null if none exists)
        $defaultRegion = Region::where('country_id', $countryId)->first();

        return $defaultRegion?->id;
    }

    /**
     * Assign a region to a customer based on their postal code.
     *
     * @param  int  $customerId  The customer ID
     * @param  string|null  $postalCode  The customer's postal code
     * @param  int  $countryId  The customer's country ID
     * @return int|null The assigned region ID
     */
    public function assignRegionToCustomer(int $customerId, ?string $postalCode, int $countryId): ?int
    {
        if (! $postalCode) {
            // No postal code, assign default region for country
            $defaultRegion = Region::where('country_id', $countryId)->first();
            $regionId = $defaultRegion?->id;
        } else {
            $regionId = $this->findRegionByPostalCode($postalCode, $countryId);
        }

        if ($regionId) {
            // Sync the pivot table
            \Illuminate\Support\Facades\DB::table('customer_regions')->updateOrInsert(
                ['customer_id' => $customerId],
                [
                    'region_id' => $regionId,
                    'assigned_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Also sync the default address region to prevent mismatches
            \Illuminate\Support\Facades\DB::table('customer_addresses')
                ->where('customer_id', $customerId)
                ->where('is_default', 1)
                ->update(['region_id' => $regionId]);
        }

        return $regionId;
    }
}
