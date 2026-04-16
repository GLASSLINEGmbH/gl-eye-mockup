<?php

declare(strict_types=1);

namespace Src\Presentation\System\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Workspace\Entities\Workspace;

class FixWorkspaceAssignmentsCommand extends Command
{
    protected $signature = 'system:fix-workspaces 
                            {--dry-run : Preview changes without applying}
                            {--force : Skip confirmation}
                            {--delete-duplicates : Delete the mismatched customer if a duplicate exists in the target workspace}';

    protected $description = 'Audit and fix customer workspace assignments based on primary address country';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        $this->info('🏢 Starting workspace assignment audit...');
        $this->newLine();

        // Pre-fix: Correct San Marino country IDs (often mislabeled as 1/DE)
        if (! $dryRun) {
            $updatedSM = DB::table('customer_addresses')
                ->where('formatted_address', 'LIKE', '%San Marino%')
                ->where('country_id', '!=', 45)
                ->update(['country_id' => 45]);

            if ($updatedSM > 0) {
                $this->info("✨ Fixed {$updatedSM} San Marino addresses with wrong country ID.");
            }
        }

        // Map Country ID to Workspace ID
        $mapping = DB::table('workspaces')
            ->whereNotNull('country_id')
            ->pluck('id', 'country_id')
            ->toArray();

        // Manual Overrides / Additions
        // San Marino (45) -> Italy Workspace (5)
        $mapping[45] = 5;
        // Vatican (46?) -> Italy Workspace (5) if needed, but sticking to known user request

        // Find mismatches: Default address country has a dedicated workspace,

        // Find mismatches: Default address country has a dedicated workspace,
        // but the customer is in a different workspace.
        $mismatches = DB::table('customer_addresses as ca')
            ->join('customers as c', 'ca.customer_id', '=', 'c.id')
            ->join('countries as country', 'ca.country_id', '=', 'country.id')
            ->join('workspaces as w', 'c.workspace_id', '=', 'w.id')
            ->where('ca.is_default', true)
            ->whereIn('ca.country_id', array_keys($mapping))
            ->whereRaw('c.workspace_id != (SELECT id FROM workspaces WHERE country_id = ca.country_id)')
            ->select([
                'c.id as customer_id',
                'c.company',
                'ca.city',
                'ca.country_id as address_country_id',
                'country.code as country_code',
                'c.workspace_id as current_workspace_id',
                'w.name as current_workspace_name',
            ])
            ->get();

        if ($mismatches->isEmpty()) {
            $this->info('✅ No customer workspace mismatches found.');
        } else {
            $this->warn("⚠️  Found {$mismatches->count()} customers in the wrong workspace.");
            $this->newLine();

            $this->table(
                ['ID', 'Company', 'City', 'Country', 'Current Workspace', 'Target Workspace'],
                $mismatches->map(function ($m) use ($mapping) {
                    $targetWorkspaceId = $mapping[$m->address_country_id];
                    $targetWorkspaceName = DB::table('workspaces')->where('id', $targetWorkspaceId)->value('name');

                    return [
                        $m->customer_id,
                        $m->company,
                        $m->city,
                        $m->country_code,
                        $m->current_workspace_name,
                        $targetWorkspaceName,
                    ];
                })
            );
        }

        if ($dryRun) {
            $this->info('Dry run mode enabled.');
        } elseif (! $mismatches->isEmpty()) {
            if (! $this->option('force') && ! $this->confirm('Do you want to fix these assignments?')) {
                $this->info('Aborted.');

                return self::FAILURE;
            }

            $this->info('Fixing assignments...');
            $bar = $this->output->createProgressBar($mismatches->count());
            $bar->start();

            $successCount = 0;
            $conflictCount = 0;
            $conflicts = [];

            foreach ($mismatches as $m) {
                $targetWorkspaceId = $mapping[$m->address_country_id];

                try {
                    DB::table('customers')
                        ->where('id', $m->customer_id)
                        ->update([
                            'workspace_id' => $targetWorkspaceId,
                            'country_id' => $m->address_country_id,
                            'updated_at' => now(),
                        ]);
                    $successCount++;
                } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                    if ($this->option('delete-duplicates')) {
                        DB::table('customers')->where('id', $m->customer_id)->delete();
                        $successCount++;
                    } else {
                        $conflictCount++;
                        $conflicts[] = [
                            'id' => $m->customer_id,
                            'company' => $m->company,
                            'target_ws' => $targetWorkspaceId,
                        ];
                    }
                }

                $bar->advance();
            }

            $bar->finish();
            $this->newLine(2);

            if ($successCount > 0) {
                $this->info("✅ {$successCount} workspace assignments fixed successfully.");
            }

            if ($conflictCount > 0) {
                $this->warn("⚠️  {$conflictCount} assignments failed due to duplicate constraints (already exists in target workspace).");
                $this->table(
                    ['ID', 'Company', 'Problem'],
                    array_map(fn ($c) => [$c['id'], $c['company'], 'Duplicate in target workspace'], $conflicts)
                );
            }
        }

        // --- Fix LEADS as well ---
        $this->newLine();
        $this->info('🕵️  Checking Leads...');

        // Verify country codes map to IDs first
        // We need Country Code (IT) -> Country ID (5) -> Workspace (5)
        $codeToWorkspace = [];
        $countries = DB::table('countries')->whereIn('id', array_keys($mapping))->get();
        foreach ($countries as $c) {
            $codeToWorkspace[$c->code] = $mapping[$c->id];
        }

        $leadMismatches = DB::table('leads as l')
            ->join('lead_companies as lc', 'l.company_id', '=', 'lc.id')
            ->join('workspaces as w', 'l.workspace_id', '=', 'w.id')
            ->whereIn('lc.country_code', array_keys($codeToWorkspace))
            ->whereRaw('l.workspace_id != ?', [0]) // Placeholder, logic below is cleaner with filtering in PHP or complex join
            ->select(['l.id', 'lc.name', 'lc.country_code', 'l.workspace_id', 'w.name as current_workspace'])
            ->get()
            ->filter(function ($lead) use ($codeToWorkspace) {
                // Check if current workspace matches target
                $targetWs = $codeToWorkspace[$lead->country_code] ?? null;

                return $targetWs && $lead->workspace_id != $targetWs;
            });

        if ($leadMismatches->isEmpty()) {
            $this->info('✅ No lead workspace mismatches found.');
        } else {
            $this->warn("⚠️  Found {$leadMismatches->count()} leads in the wrong workspace.");

            if ($dryRun) {
                $this->table(
                    ['Lead ID', 'Company', 'Country', 'Current WS', 'Target WS'],
                    $leadMismatches->map(fn ($l) => [
                        $l->id,
                        $l->name,
                        $l->country_code,
                        $l->current_workspace,
                        // Map Back workspace id to name? Too expensive, just ID
                        $codeToWorkspace[$l->country_code],
                    ])
                );
            } else {
                $bar = $this->output->createProgressBar($leadMismatches->count());
                $bar->start();
                foreach ($leadMismatches as $lead) {
                    $targetWs = $codeToWorkspace[$lead->country_code];
                    DB::table('leads')->where('id', $lead->id)->update(['workspace_id' => $targetWs]);
                    $bar->advance();
                }
                $bar->finish();
                $this->newLine();
                $this->info("✅ Fixed {$leadMismatches->count()} lead assignments.");
            }
        }

        return self::SUCCESS;
    }
}
