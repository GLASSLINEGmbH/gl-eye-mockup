<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;

class MergeDuplicateCompaniesCommand extends Command
{
    protected $signature = 'leads:merge-duplicates
                            {--dry-run : Show what would be merged without making changes}
                            {--confirm : Actually execute the merge (required for real changes)}
                            {--limit=100 : Maximum number of duplicate groups to process}';

    protected $description = 'Merge duplicate lead companies using SalesViewer ID matching';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $confirm = $this->option('confirm');
        $limit = (int) $this->option('limit');

        if (! $dryRun && ! $confirm) {
            $this->error('❌ You must specify either --dry-run or --confirm');
            $this->info('Use --dry-run to preview changes, or --confirm to execute them.');

            return self::FAILURE;
        }

        $this->info('🔄 Merging duplicate lead companies...');
        $this->newLine();

        if ($dryRun) {
            $this->warn('⚠️  DRY RUN MODE - No changes will be made');
        } else {
            $this->warn('⚠️  LIVE MODE - Changes will be permanent!');
        }
        $this->newLine();

        // Find duplicate groups
        $duplicates = DB::table('lead_companies')
            ->select([
                DB::raw('LOWER(TRIM(name)) as norm_name'),
                DB::raw('LOWER(TRIM(COALESCE(city, ""))) as norm_city'),
                DB::raw('LOWER(TRIM(COALESCE(zip, ""))) as norm_zip'),
                'country_code',
                DB::raw('COUNT(*) as duplicate_count'),
                DB::raw('GROUP_CONCAT(id ORDER BY id) as company_ids'),
            ])
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->groupBy('norm_name', 'norm_city', 'norm_zip', 'country_code')
            ->having('duplicate_count', '>', 1)
            ->orderByDesc('duplicate_count')
            ->limit($limit)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('✅ No duplicates found to merge!');

            return self::SUCCESS;
        }

        $this->info("Found {$duplicates->count()} duplicate groups to process");
        $this->newLine();

        $stats = [
            'groups_processed' => 0,
            'companies_merged' => 0,
            'leads_migrated' => 0,
            'companies_deleted' => 0,
        ];

        $progressBar = $this->output->createProgressBar($duplicates->count());
        $progressBar->start();

        foreach ($duplicates as $duplicateGroup) {
            $companyIds = explode(',', $duplicateGroup->company_ids);

            if ($dryRun) {
                $result = $this->previewMerge($companyIds);
            } else {
                $result = $this->executeMerge($companyIds);
            }

            $stats['groups_processed']++;
            $stats['companies_merged'] += $result['merged_count'];
            $stats['leads_migrated'] += $result['leads_migrated'];
            $stats['companies_deleted'] += $result['deleted_count'];

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->info('📊 Merge Results:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Duplicate Groups Processed', $stats['groups_processed']],
                ['Companies Merged', $stats['companies_merged']],
                ['Leads Migrated', $stats['leads_migrated']],
                ['Duplicate Companies Deleted', $stats['companies_deleted']],
            ]
        );

        if ($dryRun) {
            $this->newLine();
            $this->warn('⚠️  This was a dry run. Use --confirm to apply changes.');
        } else {
            $this->newLine();
            $this->info('✅ Merge completed successfully!');
        }

        return self::SUCCESS;
    }

    private function previewMerge(array $companyIds): array
    {
        $canonical = $this->selectCanonical($companyIds);
        $duplicates = array_diff($companyIds, [$canonical->id]);

        $leadsCount = Lead::whereIn('company_id', $duplicates)->count();

        return [
            'merged_count' => count($duplicates),
            'leads_migrated' => $leadsCount,
            'deleted_count' => count($duplicates),
        ];
    }

    private function executeMerge(array $companyIds): array
    {
        return DB::transaction(function () use ($companyIds) {
            // 1. Select canonical company
            $canonical = $this->selectCanonical($companyIds);
            $duplicates = array_diff($companyIds, [$canonical->id]);

            // 2. Migrate leads
            $leadsCount = Lead::whereIn('company_id', $duplicates)->count();
            Lead::whereIn('company_id', $duplicates)->update(['company_id' => $canonical->id]);

            // 3. Merge best data from duplicates
            foreach ($duplicates as $dupId) {
                $dup = LeadCompany::find($dupId);
                if (! $dup) {
                    continue;
                }

                // Backfill missing fields in canonical
                if (! $canonical->salesviewer_id && $dup->salesviewer_id) {
                    $canonical->salesviewer_id = $dup->salesviewer_id;
                }
                if (! $canonical->phone && $dup->phone) {
                    $canonical->phone = $dup->phone;
                }
                if (! $canonical->email && $dup->email) {
                    $canonical->email = $dup->email;
                }
                if (! $canonical->description && $dup->description) {
                    $canonical->description = $dup->description;
                }
                if (! $canonical->website && $dup->website) {
                    $canonical->website = $dup->website;
                }
            }

            $canonical->save();

            // 4. Delete duplicates
            LeadCompany::whereIn('id', $duplicates)->delete();

            // 5. Log
            Log::info('Merged duplicate companies', [
                'canonical_id' => $canonical->id,
                'canonical_name' => $canonical->name,
                'merged_ids' => $duplicates,
                'leads_migrated' => $leadsCount,
            ]);

            return [
                'merged_count' => count($duplicates),
                'leads_migrated' => $leadsCount,
                'deleted_count' => count($duplicates),
            ];
        });
    }

    private function selectCanonical(array $companyIds): LeadCompany
    {
        // Priority:
        // 1. Has salesviewer_id
        // 2. Oldest created_at
        // 3. Most leads attached
        return LeadCompany::whereIn('id', $companyIds)
            ->withCount('leads')
            ->orderByRaw('salesviewer_id IS NOT NULL DESC')
            ->orderBy('created_at', 'asc')
            ->orderByDesc('leads_count')
            ->first();
    }
}
