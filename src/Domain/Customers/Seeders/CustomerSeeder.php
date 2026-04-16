<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerType;
use Src\Domain\Customers\Entities\Industry;
use Src\Infrastructure\Customers\Services\CustomerImportService;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // Path to the real customer data
        $csvPath = public_path('Adressen.csv');
        $excelPath = public_path('Adressen.xlsx');

        $importFile = file_exists($csvPath) ? $csvPath : (file_exists($excelPath) ? $excelPath : null);

        if ($importFile) {
            $this->command->info("🚀 Found real customer data at: {$importFile}");
            $this->command->info('Starting automated CSV import...');

            try {
                // Initialize the import service without geocoding for speed
                // Similar to the customers:import command behavior
                $importService = new CustomerImportService;

                $stats = $importService->import(
                    $importFile,
                    1, // Default workspace ID
                    false, // Not a dry run
                    1000, // Chunk size
                    function ($totalRows, $currentRow, $message) {
                        static $progressBar = null;

                        if ($progressBar === null && $totalRows > 0) {
                            $progressBar = $this->command->getOutput()->createProgressBar($totalRows);
                            $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
                            $progressBar->start();
                        }

                        if ($progressBar) {
                            $progressBar->setMessage($message);
                            $progressBar->setProgress($currentRow);
                        }
                    }
                );

                $this->command->newLine(2);
                $this->command->info("✓ Imported {$stats['imported']} customers ({$stats['errors']} errors)");

                return;
            } catch (\Exception $e) {
                $this->command->error("Import failed: {$e->getMessage()}");
                $this->command->warn('Falling back to sample factory...');
            }
        }

        // Fallback to sample data if no real data found or import failed
        $workspace = \Src\Domain\Workspace\Entities\Workspace::first();

        if (! $workspace) {
            $this->command->warn('⚠ No workspace found. Skipping customer seeding.');

            return;
        }

        // Get some types and industries to assign
        $customerType = CustomerType::where('code', 'CUSTOMER')->first();
        $industry = Industry::where('code', 'ARCH')->first();

        // Create sample customers
        Customer::factory()
            ->count(10)
            ->create([
                'workspace_id' => $workspace->id,
                'customer_type_id' => $customerType?->id,
                'industry_id' => $industry?->id,
                'country_id' => $workspace->country_id,
            ]);

        $this->command->info('✓ Sample customers created');
    }
}
