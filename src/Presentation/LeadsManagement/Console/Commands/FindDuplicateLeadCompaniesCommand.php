<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FindDuplicateLeadCompaniesCommand extends Command
{
    protected $signature = 'leads:find-duplicates
                            {--export= : Export results to file}
                            {--limit=50 : Maximum number of duplicate groups to show}';

    protected $description = 'Find and report duplicate lead companies based on name, city, zip, and country';

    public function handle(): int
    {
        $this->info('🔍 Scanning for duplicate lead companies...');
        $this->newLine();

        // Find duplicates by grouping on normalized identifier
        $duplicates = DB::table('lead_companies')
            ->select([
                DB::raw('LOWER(TRIM(name)) as norm_name'),
                DB::raw('LOWER(TRIM(COALESCE(city, ""))) as norm_city'),
                DB::raw('LOWER(TRIM(COALESCE(zip, ""))) as norm_zip'),
                'country_code',
                DB::raw('COUNT(*) as duplicate_count'),
                DB::raw('GROUP_CONCAT(id ORDER BY id) as company_ids'),
                DB::raw('GROUP_CONCAT(fingerprint ORDER BY id SEPARATOR "|") as fingerprints'),
                DB::raw('GROUP_CONCAT(salesviewer_id ORDER BY id SEPARATOR "|") as sv_ids'),
                DB::raw('MIN(name) as display_name'),
                DB::raw('MIN(city) as display_city'),
                DB::raw('MIN(zip) as display_zip'),
            ])
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->groupBy('norm_name', 'norm_city', 'norm_zip', 'country_code')
            ->having('duplicate_count', '>', 1)
            ->orderByDesc('duplicate_count')
            ->limit((int) $this->option('limit'))
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('✅ No duplicates found!');

            return self::SUCCESS;
        }

        // Display summary
        $totalDuplicateGroups = $duplicates->count();
        $totalDuplicateEntries = $duplicates->sum('duplicate_count') - $totalDuplicateGroups;

        $this->warn("⚠️  Found {$totalDuplicateGroups} duplicate groups");
        $this->warn("   ({$totalDuplicateEntries} extra entries that could be merged)");
        $this->newLine();

        // Display detailed table
        $this->table(
            ['Name', 'City', 'ZIP', 'Country', 'Count', 'IDs', 'Has SV IDs?'],
            $duplicates->map(function ($dup) {
                $svIds = explode('|', $dup->sv_ids ?? '');
                $hasSvIds = ! empty(array_filter($svIds, fn ($id) => $id !== null && $id !== ''));

                return [
                    substr($dup->display_name, 0, 30),
                    $dup->display_city,
                    $dup->display_zip,
                    $dup->country_code,
                    $dup->duplicate_count,
                    $dup->company_ids,
                    $hasSvIds ? '✓' : '✗',
                ];
            })
        );

        // Export option
        if ($exportPath = $this->option('export')) {
            $this->exportDuplicates($duplicates, $exportPath);
        }

        // Get total stats
        $this->newLine();
        $totals = DB::table('lead_companies')
            ->selectRaw('
                COUNT(*) as total_companies,
                COUNT(DISTINCT CONCAT(
                    LOWER(TRIM(name)), "|",
                    LOWER(TRIM(COALESCE(city, ""))), "|",
                    LOWER(TRIM(COALESCE(zip, ""))), "|",
                    country_code
                )) as unique_companies
            ')
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->first();

        $this->info('📊 Overall Statistics:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Company Entries', $totals->total_companies],
                ['Unique Companies', $totals->unique_companies],
                ['Duplicate Entries', $totals->total_companies - $totals->unique_companies],
                ['Duplicate Groups', $totalDuplicateGroups],
            ]
        );

        return self::SUCCESS;
    }

    private function exportDuplicates($duplicates, string $path): void
    {
        $csv = fopen($path, 'w');
        fputcsv($csv, ['Name', 'City', 'ZIP', 'Country', 'Duplicate Count', 'Company IDs', 'Fingerprints', 'SalesViewer IDs']);

        foreach ($duplicates as $dup) {
            fputcsv($csv, [
                $dup->display_name,
                $dup->display_city,
                $dup->display_zip,
                $dup->country_code,
                $dup->duplicate_count,
                $dup->company_ids,
                $dup->fingerprints,
                $dup->sv_ids,
            ]);
        }

        fclose($csv);
        $this->info("✅ Exported to: {$path}");
    }
}
