<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Leads\Entities\Lead;

class FixWrongAssignmentsCommand extends Command
{
    protected $signature = 'leads:fix-assignments {--dry-run : Show what would be fixed without making changes}';

    protected $description = 'Fix leads assigned to users outside their territory';

    public function handle(): void
    {
        $this->info('Checking for wrong assignments...');
        $isDryRun = $this->option('dry-run');

        // Find leads with wrong assignments
        $wrongAssignments = $this->findWrongAssignments();

        if ($wrongAssignments->isEmpty()) {
            $this->info('✓ No wrong assignments found!');

            return;
        }

        $this->warn("Found {$wrongAssignments->count()} leads with wrong assignments.");

        if ($isDryRun) {
            $this->info("\n=== DRY RUN MODE - No changes will be made ===\n");
        }

        $stats = [
            'fixed' => 0,
            'no_valid_user' => 0,
            'errors' => 0,
        ];

        $bar = $this->output->createProgressBar($wrongAssignments->count());

        foreach ($wrongAssignments as $lead) {
            try {
                $regionId = $lead->company->region_id;

                // Get valid users for this region with lead counts
                $validUsers = DB::table('user_territories')
                    ->join('users', 'user_territories.user_id', '=', 'users.id')
                    ->where('user_territories.region_id', $regionId)
                    ->where('users.access_to_leads', true)
                    ->select('user_territories.user_id')
                    ->get()
                    ->pluck('user_id');

                if ($validUsers->isEmpty()) {
                    $stats['no_valid_user']++;
                    $this->warn("\nLead {$lead->id}: No valid users found for region {$regionId}");
                    $bar->advance();

                    continue;
                }

                // Use round-robin: assign to user with least leads in this region
                $userLeadCounts = DB::table('leads')
                    ->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
                    ->whereIn('leads.assigned_to_user_id', $validUsers)
                    ->where('lead_companies.region_id', $regionId)
                    ->select('leads.assigned_to_user_id', DB::raw('COUNT(*) as lead_count'))
                    ->groupBy('leads.assigned_to_user_id')
                    ->get()
                    ->keyBy('assigned_to_user_id');

                // Find user with least leads (or hasn't been assigned any yet)
                $targetUserId = null;
                $minCount = PHP_INT_MAX;

                foreach ($validUsers as $userId) {
                    $count = $userLeadCounts->get($userId)->lead_count ?? 0;
                    if ($count < $minCount) {
                        $minCount = $count;
                        $targetUserId = $userId;
                    }
                }

                if (! $targetUserId) {
                    $targetUserId = $validUsers->first();
                }

                if (! $isDryRun) {
                    $lead->assignedUsers()->sync($validUsers);
                    $lead->update([
                        'assigned_to_user_id' => $targetUserId,
                        'assigned_at' => now(),
                    ]);
                }

                $stats['fixed']++;

            } catch (\Exception $e) {
                $stats['errors']++;
                $this->error("\nError fixing lead {$lead->id}: ".$e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Display results
        $this->info('=== Results ===');
        $this->line("Fixed: {$stats['fixed']}");
        if ($stats['no_valid_user'] > 0) {
            $this->warn("No valid user found: {$stats['no_valid_user']}");
        }
        if ($stats['errors'] > 0) {
            $this->error("Errors: {$stats['errors']}");
        }

        if ($isDryRun) {
            $this->info("\n=== DRY RUN COMPLETE - Run without --dry-run to apply changes ===");
        } else {
            $this->info("\n✓ Assignment fixes completed!");
        }
    }

    private function findWrongAssignments()
    {
        // Find leads where assigned_to_user_id is NOT in the valid users for that lead's region
        return Lead::whereNotNull('assigned_to_user_id')
            ->whereHas('company', function ($q) {
                $q->whereNotNull('region_id');
            })
            ->with(['company'])
            ->get()
            ->filter(function ($lead) {
                $regionId = $lead->company->region_id;

                // Get valid user IDs for this region
                $validUserIds = DB::table('user_territories')
                    ->join('users', 'user_territories.user_id', '=', 'users.id')
                    ->where('user_territories.region_id', $regionId)
                    ->where('users.access_to_leads', true)
                    ->pluck('user_territories.user_id')
                    ->toArray();

                // Check if current assignment is NOT in the valid list
                return ! in_array($lead->assigned_to_user_id, $validUserIds);
            });
    }
}
