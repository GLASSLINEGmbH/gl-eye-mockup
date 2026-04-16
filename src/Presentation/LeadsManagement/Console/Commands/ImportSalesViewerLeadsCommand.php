<?php

namespace Src\Presentation\LeadsManagement\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Leads\Entities\ImportLog;
use Src\Infrastructure\Leads\Adapters\SalesViewerAdapter;
use Src\Infrastructure\Leads\Jobs\ImportSalesViewerLeadJob;

class ImportSalesViewerLeadsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leads:import-salesviewer 
                            {--days= : Number of days to look back for sessions}
                            {--from= : Start date (YYYY-MM-DD)}
                            {--to= : End date (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import leads from SalesViewer API';

    /**
     * Execute the console command.
     */
    public function handle(SalesViewerAdapter $salesViewerAdapter)
    {
        $days = $this->option('days');
        $fromDate = $this->option('from');
        $toDate = $this->option('to');

        try {
            if ($fromDate) {
                $from = $fromDate;
                $to = $toDate ?? now()->format('Y-m-d');
                $this->info("Fetching SalesViewer sessions from {$from} to {$to}...");
                $response = $salesViewerAdapter->fetchSessionsForDateRange($from, $to);
            } elseif ($days) {
                $days = (int) $days;
                $this->info("Fetching SalesViewer sessions for the last {$days} days...");
                $to = now()->format('Y-m-d');
                $from = now()->subDays($days)->format('Y-m-d');
                $response = $salesViewerAdapter->fetchSessionsForDateRange($from, $to);
            } else {
                // Default to 7 days if nothing specified
                $this->info('Fetching SalesViewer sessions for the last 7 days (default)...');
                $response = $salesViewerAdapter->fetchRecentSessions();
            }

            $sessions = $response['sessions'] ?? [];
            $count = count($sessions);

            if ($count === 0) {
                $this->warn('No sessions found.');

                return;
            }

            $this->info("Found {$count} sessions. Starting import...");

            // Create Import Log
            $log = ImportLog::create([
                'title' => 'SalesViewer Import (CLI)',
                'status' => 'running',
                'type' => 'salesviewer',
                'total_items' => $count,
                'started_at' => now(),
                'metadata' => ['triggered_by' => 'cli', 'days' => $days],
            ]);

            $bar = $this->output->createProgressBar($count);
            $bar->start();

            foreach ($sessions as $session) {
                ImportSalesViewerLeadJob::dispatch(
                    sessionData: $session,
                    batchId: (string) $log->id,
                    importLogId: $log->id
                );
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info("Successfully dispatched {$count} jobs to the queue.");
            $this->info("Check status via 'php artisan queue:work' or the Dashboard.");

        } catch (\Exception $e) {
            $this->error('Error: '.$e->getMessage());

            return 1;
        }
    }
}
