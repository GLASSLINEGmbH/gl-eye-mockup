<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Geo\Entities\Land;
use Src\Domain\Geo\Entities\Region;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;

class AssignLeadsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leads:assign {--chunk=1000 : The number of records to process at once}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign regions and users to leads based on company address.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Starting lead assignment...');

        $chunkSize = (int) $this->option('chunk');

        // 1. Assign Regions to Lead Companies
        $companiesWithoutRegion = LeadCompany::whereNull('region_id')
            ->where(function ($q) {
                $q->whereNotNull('zip')->orWhereNotNull('country_code');
            });

        $totalCompanies = $companiesWithoutRegion->count();
        $this->info("Found {$totalCompanies} companies without region.");

        $bar = $this->output->createProgressBar($totalCompanies);

        $companiesWithoutRegion->chunk($chunkSize, function ($companies) use ($bar) {
            foreach ($companies as $company) {
                // Find Country
                $country = Land::where('code', $company->country_code)->first();
                if (! $country) {
                    $bar->advance();

                    continue;
                }

                $regionId = $this->determineRegionId($company->zip, $country->id);

                if ($regionId) {
                    $company->update(['region_id' => $regionId]);
                }

                $bar->advance();
            }
        });
        $bar->finish();
        $this->newLine();

        // 2. Assign Users to Leads based on Company Region
        // INFO: Process ALL leads to ensure pivot table is synced for Multi-User visibility
        $leadsQuery = Lead::whereHas('company', function ($q) {
            $q->whereNotNull('region_id');
        })
            ->with(['company']);

        $totalLeads = $leadsQuery->count();
        $this->info("Found {$totalLeads} leads with valid region to sync.");

        $barLeads = $this->output->createProgressBar($totalLeads);

        $leadsQuery->chunk($chunkSize, function ($leads) use ($barLeads) {
            foreach ($leads as $lead) {
                $regionId = $lead->company->region_id;

                // Find Users for Region
                $userIds = DB::table('user_territories')
                    ->join('users', 'user_territories.user_id', '=', 'users.id')
                    ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                    ->join('roles', 'user_roles.role_id', '=', 'roles.id')
                    ->where('user_territories.region_id', $regionId)
                    ->where('roles.name', 'Sales Representative')
                    ->pluck('user_territories.user_id');

                if ($userIds->isNotEmpty()) {
                    // 1. Always sync pivot table (Multi-Assignment)
                    $lead->assignedUsers()->sync($userIds);

                    $barLeads->advance();

                    continue;
                } else {
                    // No users found for this region: Logic to clear assignment?
                    // Or keep as is (orphan)? The diagnosis tool handles orphans.
                }

                $barLeads->advance();
            }
        });

        $barLeads->finish();
        $this->newLine();
        $this->info('Lead assignment completed.');
    }

    private function determineRegionId(?string $zip, int $countryId): ?int
    {
        // 1. Try matching by postal code range
        if ($zip) {
            $regionId = DB::table('postal_codes')
                ->join('regions', 'postal_codes.region_id', '=', 'regions.id')
                ->where('regions.country_id', $countryId)
                ->where('postal_codes.start_code', '<=', $zip)
                ->where('postal_codes.end_code', '>=', $zip)
                ->value('postal_codes.region_id');

            if ($regionId) {
                return (int) $regionId;
            }
        }

        // 2. Try matching by country for whole-country regions
        $regionId = DB::table('regions')
            ->where('country_id', $countryId)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('postal_codes')
                    ->whereColumn('postal_codes.region_id', 'regions.id');
            })
            ->value('id');

        return $regionId ? (int) $regionId : null;
    }
}
