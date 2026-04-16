<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Leads\Services\CompanyFingerprintService;
use Src\Domain\Leads\ValueObjects\CompanyName;
use Src\Domain\Leads\ValueObjects\CountryCode;
use Src\Domain\Leads\ValueObjects\PostalCode;
use Src\Infrastructure\Leads\Services\SalesViewerService;

class BackfillSalesViewerIdsCommand extends Command
{
    protected $signature = 'leads:backfill-salesviewer-ids
                            {--from=2025-01-01 : Start date for API data fetch}
                            {--to= : End date (defaults to today)}
                            {--dry-run : Show what would be updated without saving}';

    protected $description = 'Backfill SalesViewer IDs from API data for existing lead companies';

    public function __construct(
        private readonly SalesViewerService $salesViewerService,
        private readonly CompanyFingerprintService $fingerprintService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $from = $this->option('from');
        $to = $this->option('to') ?? now()->format('Y-m-d');
        $dryRun = $this->option('dry-run');

        $this->info('🔄 Backfilling SalesViewer IDs from API...');
        $this->newLine();

        if ($dryRun) {
            $this->warn('⚠️  DRY RUN MODE - No changes will be saved');
            $this->newLine();
        }

        $this->info("Date range: {$from} to {$to}");
        $this->newLine();

        // Stats
        $stats = [
            'sessions_fetched' => 0,
            'companies_matched' => 0,
            'ids_backfilled' => 0,
            'already_had_id' => 0,
            'not_found' => 0,
        ];

        // Fetch sessions page by page
        $page = 1;
        $pageSize = 1000;

        $this->info('Fetching sessions from SalesViewer API...');
        $progressBar = $this->output->createProgressBar();
        $progressBar->start();

        do {
            $result = $this->salesViewerService->fetchSessions([
                'from' => $from,
                'to' => $to,
                'page' => $page,
                'pageSize' => $pageSize,
            ]);

            $sessions = $result['sessions'];
            $count = count($sessions);
            $stats['sessions_fetched'] += $count;

            // Process each session's company
            foreach ($sessions as $session) {
                $companyData = $session['company'] ?? [];

                if (empty($companyData['id']) || empty($companyData['name'])) {
                    continue; // Skip invalid data
                }

                $svId = $companyData['id'];

                // Try to find company in database
                $company = $this->findCompanyInDatabase($companyData);

                if (! $company) {
                    $stats['not_found']++;

                    continue;
                }

                $stats['companies_matched']++;

                // Prepare data update
                $updateData = [
                    'salesviewer_id' => $svId,
                    'phone' => $companyData['phone'] ?? $company->phone,
                    'email' => $companyData['email'] ?? $company->email,
                    'description' => $companyData['intro_text'] ?? $company->description,
                    'website' => $companyData['url'] ?? $company->website,
                ];

                // Check if already has SalesViewer ID
                if ($company->salesviewer_id) {
                    $stats['already_had_id']++;

                    // Verify it matches
                    if ($company->salesviewer_id !== $svId) {
                        $this->newLine();
                        $this->warn("  Mismatch for {$company->name}: DB has {$company->salesviewer_id}, API has {$svId}");

                        continue; // Skip mismatch
                    }
                } else {
                    $stats['ids_backfilled']++;
                }

                // Update the data (fields + ID if missing)
                if (! $dryRun) {
                    try {
                        $company->update(array_filter($updateData, fn ($val) => ! is_null($val)));
                    } catch (\Illuminate\Database\QueryException $e) {
                        // Unique constraint violation check for salesviewer_id
                        // We can still try to update the other fields if ID matches
                        if ($company->salesviewer_id === $svId) {
                            unset($updateData['salesviewer_id']);
                            $company->update(array_filter($updateData, fn ($val) => ! is_null($val)));
                        } else {
                            $this->newLine();
                            $this->warn("  Conflict for {$company->name}: ID {$svId} already exists on another record");
                        }
                    }
                }

                $progressBar->advance();
            }

            $page++;

            // Stop if we got less than pageSize (last page)
            if ($count < $pageSize) {
                break;
            }

        } while (true);

        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->info('📊 Backfill Results:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Sessions Fetched from API', $stats['sessions_fetched']],
                ['Companies Matched in DB', $stats['companies_matched']],
                ['SalesViewer IDs Backfilled', $stats['ids_backfilled']],
                ['Already Had SV ID', $stats['already_had_id']],
                ['Not Found in DB', $stats['not_found']],
            ]
        );

        if ($dryRun) {
            $this->newLine();
            $this->warn('⚠️  This was a dry run. Run without --dry-run to apply changes.');
        }

        return self::SUCCESS;
    }

    private function findCompanyInDatabase(array $companyData): ?LeadCompany
    {
        $svId = $companyData['id'] ?? null;
        $name = $companyData['name'] ?? '';
        $zip = $companyData['zip'] ?? '';
        $city = $companyData['city'] ?? '';
        $countryCode = strtoupper($companyData['countryCode'] ?? 'DE');

        // Try by SalesViewer ID first (might have been set by concurrent import)
        if ($svId) {
            $company = LeadCompany::where('salesviewer_id', $svId)->first();
            if ($company) {
                return $company;
            }
        }

        // Try by fingerprint
        try {
            $fingerprint = $this->fingerprintService->buildFingerprint(
                new CompanyName($name),
                new PostalCode($zip),
                new CountryCode($countryCode)
            );

            $company = LeadCompany::where('fingerprint', $fingerprint->value())->first();
            if ($company) {
                return $company;
            }
        } catch (\Exception $e) {
            // Invalid data for fingerprint, skip
        }

        // Try by exact match on name + city + zip + country
        $company = LeadCompany::where('name', $name)
            ->where('city', $city)
            ->where('zip', $zip)
            ->where('country_code', $countryCode)
            ->first();

        return $company;
    }
}
