<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Observers;

use Src\Domain\Geo\Services\RegionAssignmentDomainService;
use Src\Domain\Leads\Entities\LeadCompany;

/**
 * Observer for LeadCompany logic.
 * Ensures that whenever a LeadCompany is created or updated, it is assigned a valid Region.
 */
class LeadCompanyObserver
{
    public function __construct(
        private RegionAssignmentDomainService $regionService
    ) {}

    /**
     * Handle the LeadCompany "saving" event.
     */
    public function saving(LeadCompany $company): void
    {
        // If zip or country changed, re-assign region.
        // Also if it's new and has these fields.
        // LeadCompany table uses 'country' (String name?) or 'country_code'?
        // The Entity has 'country' and 'country_code'.
        // BUT the Service needs Country ID (Int).
        // Does LeadCompany have 'country_id'?
        // Let's check schema. If not, we might need to lookup Country ID from Code or Name.

        // Wait, schema (Step 1250) showed fillable:
        // 'country', 'country_code', 'country_code3', 'region_id'.
        // IT DOES NOT HAVE 'country_id' integer FK?
        // If not, we can't use the Service easily without resolving Country ID first.

        // Assumption: We need to resolve Country ID from 'country_code' (e.g. 'DE', 'IT').
        // We can use Country repository or DB query.

        if ($company->isDirty(['zip', 'country_code', 'country'])) {
            $this->assignRegion($company);
        }
    }

    private function assignRegion(LeadCompany $company): void
    {
        // Try to resolve Country ID
        $countryId = null;

        if ($company->country_code) {
            $countryId = \Src\Domain\Country\Entities\Country::where('code', $company->country_code)->value('id');
        } elseif ($company->country) {
            // Try matching name? Risky but better than nothing.
            $countryId = \Src\Domain\Country\Entities\Country::where('name', $company->country)->value('id');
        }

        if ($countryId) {
            $regionId = $this->regionService->determineRegionId(
                (int) $countryId,
                $company->zip
            );

            if ($regionId) {
                $company->region_id = $regionId;
            }
        }
    }
}
