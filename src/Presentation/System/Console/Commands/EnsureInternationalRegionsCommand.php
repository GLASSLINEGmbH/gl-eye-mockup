<?php

declare(strict_types=1);

namespace Src\Presentation\System\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Geo\Entities\Region;

class EnsureInternationalRegionsCommand extends Command
{
    protected $signature = 'system:ensure-international-regions 
                            {--dry-run : Preview changes without applying}';

    protected $description = 'Ensure every international country has at least one "Catch-All" region.';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        $this->info('🌍 Checking International Regions...');

        // Skip Germany (ID 1) as it uses specific PLZ regions
        $countries = Country::where('id', '!=', 1)->get();
        // Map country_id to workspace_id
        $workspaceMap = \Src\Domain\Workspace\Entities\Workspace::whereNotNull('country_id')
            ->pluck('id', 'country_id')
            ->toArray();

        // Roles: Sales Rep (3) and Sales Team Leader (4)
        $salesRoleIds = [3, 4];

        $createdCount = 0;
        $assignedCount = 0;

        foreach ($countries as $country) {
            // Find or Create Region
            /** @var Region $region */
            $region = Region::firstOrCreate(
                ['country_id' => $country->id],
                ['name' => $country->name]
            );

            if ($region->wasRecentlyCreated) {
                $this->info("Created missing region for: {$country->name} ({$country->code})");
                if (! $dryRun) {
                    $createdCount++;
                }
            } else {
                if ($region->id && ! $dryRun) {
                    // Region exists, but we still might need to sync users?
                    // Let's check assignments anyway.
                }
            }

            // --- Auto-Assign Sales Reps ---
            if (isset($workspaceMap[$country->id])) {
                $workspaceId = $workspaceMap[$country->id];

                // Find eligible users: Has Sales Role AND Access to this Workspace
                $eligibleUsers = \Src\Domain\Users\Entities\User::query()
                    ->whereHas('roles', fn ($q) => $q->whereIn('roles.id', $salesRoleIds))
                    ->whereHas('workspaces', fn ($q) => $q->where('workspaces.id', $workspaceId))
                    ->get();

                foreach ($eligibleUsers as $user) {
                    // check if already assigned
                    $exists = \Illuminate\Support\Facades\DB::table('user_territories')
                        ->where('user_id', $user->id)
                        ->where('region_id', $region->id)
                        ->exists();

                    if (! $exists) {
                        $this->info("  -> Assigning {$user->name} ({$user->email}) to region {$region->name}");

                        if (! $dryRun) {
                            \Illuminate\Support\Facades\DB::table('user_territories')->insert([
                                'user_id' => $user->id,
                                'region_id' => $region->id,
                                'assigned_at' => now(),
                                'assigned_by' => null, // System
                            ]);
                            $assignedCount++;
                        }
                    }
                }
            }
        }

        if ($dryRun) {
            $this->info('Dry run complete. (Counts are estimates)');
        } else {
            $this->info("✅ Created {$createdCount} international regions.");
            $this->info("✅ Assigned {$assignedCount} sales representatives to regions.");
        }

        return self::SUCCESS;
    }
}
