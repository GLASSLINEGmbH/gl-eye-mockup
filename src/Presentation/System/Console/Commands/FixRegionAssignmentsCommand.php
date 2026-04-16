<?php

declare(strict_types=1);

namespace Src\Presentation\System\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Geo\Services\RegionAssignmentDomainService;
use Src\Domain\Leads\Entities\LeadCompany;

class FixRegionAssignmentsCommand extends Command
{
    protected $signature = 'system:fix-regions 
                            {--dry-run : Preview changes without applying}
                            {--only-orphans : Only process records without a region}';

    protected $description = 'Audit and fix region assignments for all customers and leads using centralized logic';

    public function __construct(
        private readonly RegionAssignmentDomainService $regionService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $onlyOrphans = $this->option('only-orphans');

        $this->info('🗺️  Starting region assignment audit...');
        $this->newLine();

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No changes will be saved');
        }

        // 1. Process Customers
        $this->processCustomers($dryRun, $onlyOrphans);

        // 2. Process Leads
        $this->processLeads($dryRun, $onlyOrphans);

        $this->newLine();
        $this->info('✅ Audit complete!');

        return self::SUCCESS;
    }

    private function processCustomers(bool $dryRun, bool $onlyOrphans): void
    {
        $this->info('Processing Customer Addresses...');

        $query = CustomerAddress::query()->with('customer');
        if ($onlyOrphans) {
            $query->whereNull('region_id');
        }

        $addresses = $query->get();
        $bar = $this->output->createProgressBar($addresses->count());
        $bar->start();

        $fixedCount = 0;

        foreach ($addresses as $address) {
            $newRegionId = $this->regionService->determineRegionId(
                (int) $address->country_id,
                $address->postal_code
            );

            if ($newRegionId && $newRegionId !== (int) $address->region_id) {
                if (! $dryRun) {
                    $address->update(['region_id' => $newRegionId]);

                    // Also sync pivot if it's default
                    if ($address->is_default) {
                        DB::table('customer_regions')->updateOrInsert(
                            ['customer_id' => $address->customer_id],
                            ['region_id' => $newRegionId, 'updated_at' => now()]
                        );
                    }
                }
                $fixedCount++;
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("  Found {$fixedCount} Customer region inconsistencies.");
    }

    private function processLeads(bool $dryRun, bool $onlyOrphans): void
    {
        $this->info('Processing Lead Companies...');

        $query = LeadCompany::query();
        if ($onlyOrphans) {
            $query->whereNull('region_id');
        }

        $companies = $query->get();
        $bar = $this->output->createProgressBar($companies->count());
        $bar->start();

        $fixedCount = 0;

        // Country cache to avoid repeated queries
        $countryCache = [];

        foreach ($companies as $company) {
            $countryCode = $company->country_code;
            if (! $countryCode) {
                continue;
            }

            if (! isset($countryCache[$countryCode])) {
                $countryCache[$countryCode] = Country::where('code', $countryCode)->value('id');
            }

            $countryId = $countryCache[$countryCode];
            if (! $countryId) {
                continue;
            }

            $newRegionId = $this->regionService->determineRegionId(
                (int) $countryId,
                $company->zip
            );

            if ($newRegionId && $newRegionId !== (int) $company->region_id) {
                if (! $dryRun) {
                    $company->update(['region_id' => $newRegionId]);
                }
                $fixedCount++;
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("  Found {$fixedCount} Lead region inconsistencies.");
    }
}
