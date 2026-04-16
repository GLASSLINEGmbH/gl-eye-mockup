<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Console\Commands;

use Illuminate\Console\Command;

class VerifySalesViewerItalianLeadsCommand extends Command
{
    protected $signature = 'salesviewer:verify-italian-leads
                            {--year= : Specific year to check (default: 2025 and 2026)}';

    protected $description = 'Verify Italian leads count from SalesViewer API vs database';

    public function handle(\Src\Infrastructure\Leads\Services\SalesViewerService $service): int
    {
        $this->info('🔍 Verifying Italian leads from SalesViewer API...');
        $this->newLine();

        $year = $this->option('year');
        $yearsToCheck = $year ? [(int) $year] : [2025, 2026];

        $allItalianCompanies = [];
        $totalSessions = 0;
        $italianSessions = 0;

        foreach ($yearsToCheck as $checkYear) {
            $this->info("Fetching {$checkYear} data...");

            $from = "{$checkYear}-01-01";
            $to = $checkYear === (int) date('Y') ? date('Y-m-d') : "{$checkYear}-12-31";

            $page = 1;
            $pageSize = 1000;

            do {
                $result = $service->fetchSessions([
                    'from' => $from,
                    'to' => $to,
                    'page' => $page,
                    'pageSize' => $pageSize,
                ]);

                $sessions = $result['sessions'];
                $count = count($sessions);
                $totalSessions += $count;

                // Filter Italian companies
                foreach ($sessions as $session) {
                    $company = $session['company'] ?? [];
                    $countryCode = strtoupper($company['countryCode'] ?? '');

                    if ($countryCode === 'IT') {
                        $italianSessions++;

                        // Use fingerprint-like key
                        $key = md5(strtolower(($company['name'] ?? '').($company['zip'] ?? '').$countryCode));

                        if (! isset($allItalianCompanies[$key])) {
                            $allItalianCompanies[$key] = [
                                'salesviewer_id' => $company['id'] ?? '',
                                'name' => $company['name'] ?? '',
                                'city' => $company['city'] ?? '',
                                'zip' => $company['zip'] ?? '',
                                'country_code' => $countryCode,
                                'session_count' => 0,
                                'fingerprint' => $key,
                            ];
                        }
                        $allItalianCompanies[$key]['session_count']++;
                    }
                }

                $this->info("  Page {$page}: {$count} sessions");
                $page++;

                // Stop if we got less than pageSize (last page)
                if ($count < $pageSize) {
                    break;
                }

            } while (true);

            $this->newLine();
        }

        // Display results
        $this->info('📊 SalesViewer API Results:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Sessions Fetched', $totalSessions],
                ['Italian Sessions', $italianSessions],
                ['Unique Italian Companies', count($allItalianCompanies)],
            ]
        );

        if (! empty($allItalianCompanies)) {
            $this->newLine();
            $this->info('🇮🇹 Italian Companies from API:');
            $this->table(
                ['SV ID', 'Name', 'City', 'ZIP', 'Sessions'],
                array_map(fn ($c) => [
                    $c['salesviewer_id'],
                    $c['name'],
                    $c['city'],
                    $c['zip'],
                    $c['session_count'],
                ], array_values($allItalianCompanies))
            );
        }

        // Now compare with database
        $this->newLine();
        $this->info('🗄️  Database Comparison:');

        $dbCompanies = \Src\Domain\Leads\Entities\Lead::query()
            ->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
            ->where('lead_companies.country_code', 'IT')
            ->select([
                'lead_companies.name',
                'lead_companies.city',
                'lead_companies.zip',
                'lead_companies.fingerprint',
                \Illuminate\Support\Facades\DB::raw('COUNT(leads.id) as session_count'),
            ])
            ->groupBy('lead_companies.id', 'lead_companies.name', 'lead_companies.city', 'lead_companies.zip', 'lead_companies.fingerprint')
            ->get();

        $this->table(
            ['Name', 'City', 'ZIP', 'Leads/Sessions', 'Fingerprint'],
            $dbCompanies->map(fn ($c) => [
                $c->name,
                $c->city,
                $c->zip,
                $c->session_count,
                substr($c->fingerprint, 0, 8).'...',
            ])->toArray()
        );

        // Final verdict
        $apiCount = count($allItalianCompanies);
        $dbCount = $dbCompanies->count();

        $this->newLine();
        if ($apiCount === $dbCount) {
            $this->info("✅ MATCH: Both API and database have {$apiCount} unique Italian companies");
        } else {
            $this->warn("⚠️  MISMATCH: API has {$apiCount} companies, DB has {$dbCount} companies");

            if ($apiCount > $dbCount) {
                $this->error('Missing companies in database - some Italian leads were not imported!');
            } else {
                $this->warn('Database has more than API - possible duplicates or manual entries');
            }
        }

        return self::SUCCESS;
    }
}
