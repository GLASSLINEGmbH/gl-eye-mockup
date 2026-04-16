<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Application\Catalog\Services\ProductVariantImportService;
use Src\Domain\Catalog\Entities\Collection;

class TestProductImportSeeder extends Seeder
{
    public function __construct(
        private readonly ProductVariantImportService $importService
    ) {}

    public function run(): void
    {
        $this->command->info('🧪 Testing Product Variant Import (CORE Support Profile)...');

        // Find CORE collection
        $collection = Collection::where('slug', 'core')->first();
        if (! $collection) {
            $this->command->error('CORE collection not found!');

            return;
        }

        // Test file path
        $testFile = base_path('../catalog/products/core/core-support-profile.xlsx');

        if (! file_exists($testFile)) {
            $this->command->error("Test file not found: {$testFile}");

            return;
        }

        $this->command->info("Importing from: {$testFile}");

        try {
            $stats = $this->importService->importFromFile($testFile, $collection);

            $this->command->info('✅ Import successful!');
            $this->command->table(
                ['Metric', 'Count'],
                [
                    ['Products Created', $stats['products']],
                    ['Variants Created', $stats['variants']],
                    ['Attributes Created', $stats['attributes']],
                    ['Rows Skipped', $stats['skipped']],
                ]
            );
        } catch (\Exception $e) {
            $this->command->error('❌ Import failed: '.$e->getMessage());
            $this->command->error('Stack trace: '.$e->getTraceAsString());
        }
    }
}
