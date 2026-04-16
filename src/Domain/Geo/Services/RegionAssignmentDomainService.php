<?php

declare(strict_types=1);

namespace Src\Domain\Geo\Services;

use Illuminate\Support\Facades\DB;
use Src\Domain\Geo\Entities\Region;

/**
 * Domain Service for assigning Regions to addresses.
 * Centralizes the logic for determining which Region an entity belongs to.
 */
class RegionAssignmentDomainService
{
    /**
     * Determine the correct Region ID based on Postal Code and Country.
     *
     * Logic:
     * 1. If Country matches German PLZ logic (e.g. ID 1), try to match Postleitzahl range.
     * 2. If valid match found, return that Region ID.
     * 3. Else (Fallthrough): Find "Whole Country" Region for that Country.
     * 4. Return null if no region exists at all for that country.
     */
    public function determineRegionId(int $countryId, ?string $postalCode = null): ?int
    {
        // 1. Try PLZ Match (Optimized for Germany/PLZ-supported countries)
        // We check if postal codes exist for this country first to avoid finding irrelevant ranges.
        // Actually, simpler: Try to find a PLZ match.
        if ($postalCode) {
            $cleanedPostalCode = strtoupper(str_replace(' ', '', trim($postalCode)));

            // Extract numeric part (German style 5 digits)
            // Modify regex if other countries supported later. For now, Germany main target.
            if (preg_match('/^(\d{5})/', $cleanedPostalCode, $matches)) {
                $numericCode = $matches[1];

                $regionId = DB::table('postal_codes')
                    ->join('regions', 'postal_codes.region_id', '=', 'regions.id')
                    ->where('regions.country_id', $countryId)
                    ->where('postal_codes.start_code', '<=', $numericCode)
                    ->where('postal_codes.end_code', '>=', $numericCode)
                    ->value('postal_codes.region_id');

                if ($regionId) {
                    return (int) $regionId;
                }
            }
        }

        // 2. Fallback: Whole Country Region
        // Logic: Find a region for this country that does NOT have postal codes linked.
        // (This differentiates "Whole Germany" from "PLZ Areas", though usually Whole Germany doesn't exist if broken down).
        // For International (Italy), there is ONLY one region -> The Whole Country one.

        // Find FIRST region for this country.
        // Ideally we pick the one explicitly marked "Whole Country" or fallback to ANY.
        // Since International only has 1, `first()` is safe.
        // For Germany, `first()` might pick "Nord". We DON'T want that if PLZ failed.
        // Wait. If Germany PLZ failed (e.g. unknown new PLZ), should we assign "Nord"? No.
        // Should we assign "Germany Default"? If it exists.
        // Current logic in `RegionAssignmentService` (Application) used `first()`.
        // `CustomerAddressObserver` used `whereNotExists(postal_codes)`.
        // I prefer the Observer logic: "Find the Catch-All Region".

        $catchAllRegionId = DB::table('regions')
            ->where('country_id', $countryId)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('postal_codes')
                    ->whereColumn('postal_codes.region_id', 'regions.id');
            })
            ->value('id');

        if ($catchAllRegionId) {
            return (int) $catchAllRegionId;
        }

        // 3. Last Resort Fallback (Use existing Application Service Logic if desired, or return null)
        // For International, the Catch-All logic works (Italy region has no PLZ).
        // For Germany, if PLZ fails, and no Catch-All exists, we verify if we should return "some" region?
        // Returning NULL behaves as "Orphan".

        return null;
    }
}
