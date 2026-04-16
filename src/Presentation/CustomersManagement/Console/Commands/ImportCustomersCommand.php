<?php

namespace Src\Presentation\CustomersManagement\Console\Commands;

use Illuminate\Console\Command;

class ImportCustomersCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'customers:import 
                            {file : Path to the CSV file (Adressen.csv)} 
                            {--workspace=1 : Default workspace ID for countries without mapping}
                            {--dry-run : Validate data without importing}
                            {--chunk=1000 : Number of rows to process per chunk}';

    /**
     * The console command description.
     */
    protected $description = 'Import customers from CSV file (Adressen.csv)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filePath = $this->argument('file');
        $workspaceId = (int) $this->option('workspace');
        $dryRun = (bool) $this->option('dry-run');
        $chunkSize = (int) $this->option('chunk');

        // Validate file exists
        if (! file_exists($filePath)) {
            $this->error("File not found: {$filePath}");

            return self::FAILURE;
        }

        $this->info('🚀 Starting customer import...');
        $this->info("File: {$filePath}");
        $this->info("Workspace: {$workspaceId}");
        $this->info("Chunk size: {$chunkSize}");

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No data will be imported');
        }

        try {
            $service = new \Src\Infrastructure\Customers\Services\CustomerImportService;

            $this->info('Reading file and counting rows...');
            $stats = $service->import(
                $filePath,
                $workspaceId,
                $dryRun,
                $chunkSize,
                function ($totalRows, $currentRow, $message) {
                    static $progressBar = null;

                    if ($progressBar === null && $totalRows > 0) {
                        $this->newLine();
                        $progressBar = $this->output->createProgressBar($totalRows);
                        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
                        $progressBar->setMessage('Starting...');
                        $progressBar->start();
                    }

                    if ($progressBar) {
                        $progressBar->setMessage($message);
                        $progressBar->setProgress($currentRow);
                    }
                }
            );

            // Display results
            $this->newLine(2);
            $this->info('✅ Import completed!');
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Total rows', $stats['total_rows']],
                    ['Imported', $stats['imported']],
                    ['Skipped', $stats['skipped']],
                    ['Errors', $stats['errors']],
                ]
            );

            if ($dryRun) {
                $this->info('Dry run complete - no changes made to database');
            }

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Import failed: '.$e->getMessage());
            $this->error($e->getTraceAsString());

            return self::FAILURE;
        }
    }
}
