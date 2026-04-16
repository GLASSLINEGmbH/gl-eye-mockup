<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Src\Application\Geo\Services\RegionAssignmentService;
use Src\Domain\Geo\Entities\Land;
use Src\Domain\Leads\Entities\LeadCompany;

class AssignRegionToCompaniesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private RegionAssignmentService $regionAssignmentService;

    public function __construct()
    {
        // Using `app()` to resolve since jobs are serialized and we want a fresh instance on handle
        // However, best practice for jobs is usually to inject in handle() or constructor if dependency is serializable is tricky.
        // But for a service, we can instantiate it or resolve it in handle.
    }

    public function handle(): void
    {
        $this->regionAssignmentService = new RegionAssignmentService;

        LeadCompany::query()
            ->whereNotNull('country_code')
            ->chunkById(100, function ($companies) {
                foreach ($companies as $company) {
                    $this->assignRegion($company);
                }
            });
    }

    private function assignRegion(LeadCompany $company): void
    {
        $zip = $company->zip;
        $countryCode = $company->country_code;

        // Find Land first
        $land = Land::where('code', $countryCode)->first();
        if (! $land) {
            return;
        }

        // Use the centralized service to find the region
        $regionId = $this->regionAssignmentService->findRegionByPostalCode($zip ?? '', $land->id);

        if ($regionId) {
            $company->update(['region_id' => $regionId]);
        }
    }
}
