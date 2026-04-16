<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Application\Catalog\Services\ProductVariantImportService;
use Src\Domain\Catalog\Entities\Collection;

class TestImportCommand extends Command
{
    protected $signature = 'test:import';

    protected $description = 'Test product variant import';

    public function handle()
    {
        try {
            $this->info('Testing import service...');

            $service = app(ProductVariantImportService::class);
            $this->info('✓ Service resolved');

            $collection = Collection::where('slug', 'core')->first();
            if (! $collection) {
                $this->error('Collection not found!');

                return 1;
            }
            $this->info("✓ Collection found: {$collection->name}");

            $file = base_path('../catalog/products/core/core-connection-element.xlsx');
            $this->info("File: {$file}");

            if (! file_exists($file)) {
                $this->error('File not found!');

                return 1;
            }
            $this->info('✓ File exists');

            $this->info('Starting import...');
            $stats = $service->importFromFile($file, $collection);

            $this->info('✓ Import successful!');
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Products', $stats['products']],
                    ['Variants', $stats['variants']],
                    ['Attributes', $stats['attributes']],
                    ['Skipped', $stats['skipped']],
                ]
            );

            return 0;
        } catch (\Exception $e) {
            $this->error('ERROR: '.$e->getMessage());
            $this->error('File: '.$e->getFile().':'.$e->getLine());
            $this->error("\nStack trace:");
            $this->error($e->getTraceAsString());

            return 1;
        }
    }
}
