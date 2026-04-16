<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Src\Application\Catalog\Services\ProductVariantImportService;
use Src\Domain\Catalog\Entities\Collection;

/**
 * Seeds product variants from XLSX files for all systems.
 */
final class ProductVariantsSeeder extends Seeder
{
    private const PRODUCTS_BASE_PATH = '../catalog/products';

    /**
     * System directory mapping.
     * Maps directory names to collection slugs.
     */
    private const SYSTEM_MAPPING = [
        'core' => 'balardo-core',
        'core-hd' => 'balardo-core-hd',
        'hybrid' => 'balardo-hybrid',
        'hybrid-hd' => 'balardo-hybrid-hd',
        'hybrid-lite' => 'balardo-hybrid-lite',
        'steel' => 'balardo-steel',
        'balmero' => 'balmero',
        'baluga-easy' => 'baluga-easy',
        'punkthalter' => 'punkthalter',
        'canopy-cloud-mit-fix-n-slide' => 'canopy-cloud-fixn-slide',
        'canopy-cloud-individuell-ohne-glass' => 'canopy-cloud-individuell',
        'canopy-cloud-ohne-glass' => 'canopy-cloud-ohne-glas',
    ];

    public function run(): void
    {
        $this->command->info('🚀 Starting Product Variants Import...');

        // Resolve the import service from the container
        $importService = app(ProductVariantImportService::class);

        $productsPath = base_path(self::PRODUCTS_BASE_PATH);

        if (! is_dir($productsPath)) {
            $this->command->error("Products directory not found: {$productsPath}");

            return;
        }

        $totalStats = [
            'systems' => 0,
            'files' => 0,
            'products' => 0,
            'variants' => 0,
            'attributes' => 0,
            'skipped' => 0,
        ];

        // Process each system directory
        foreach (self::SYSTEM_MAPPING as $directoryName => $collectionSlug) {
            $systemPath = $productsPath.'/'.$directoryName;

            if (! is_dir($systemPath)) {
                $this->command->warn("  ⚠ System directory not found: {$directoryName}");

                continue;
            }

            // Find the collection
            $collection = Collection::where('slug', $collectionSlug)->first();
            if (! $collection) {
                $this->command->error("  ❌ Collection not found for slug: {$collectionSlug}");

                continue;
            }

            $this->command->info("  📦 Processing system: {$collection->name} ({$directoryName})");

            // Get all XLSX files in the system directory
            $xlsxFiles = File::glob($systemPath.'/*.xlsx');

            if (empty($xlsxFiles)) {
                $this->command->warn("    No XLSX files found in {$directoryName}");

                continue;
            }

            $systemStats = [
                'files' => 0,
                'products' => 0,
                'variants' => 0,
                'attributes' => 0,
                'skipped' => 0,
            ];

            foreach ($xlsxFiles as $filePath) {
                $filename = basename($filePath);
                $this->command->info("    📄 Importing: {$filename}");

                try {
                    $fileStats = $importService->importFromFile($filePath, $collection);

                    $systemStats['files']++;
                    $systemStats['products'] += $fileStats['products'];
                    $systemStats['variants'] += $fileStats['variants'];
                    $systemStats['attributes'] += $fileStats['attributes'];
                    $systemStats['skipped'] += $fileStats['skipped'];

                    $this->command->info(
                        "      ✓ Products: {$fileStats['products']}, ".
                        "Variants: {$fileStats['variants']}, ".
                        "Attributes: {$fileStats['attributes']}, ".
                        "Skipped: {$fileStats['skipped']}"
                    );
                } catch (\Exception $e) {
                    $this->command->error('      ❌ Error: '.$e->getMessage());
                    $this->command->error('      Stack trace:');
                    $this->command->error($e->getTraceAsString());
                    $systemStats['skipped']++;
                }
            }

            $totalStats['systems']++;
            $totalStats['files'] += $systemStats['files'];
            $totalStats['products'] += $systemStats['products'];
            $totalStats['variants'] += $systemStats['variants'];
            $totalStats['attributes'] += $systemStats['attributes'];
            $totalStats['skipped'] += $systemStats['skipped'];

            $this->command->info(
                "  ✅ System '{$collection->name}' complete: ".
                "{$systemStats['files']} files, ".
                "{$systemStats['products']} products, ".
                "{$systemStats['variants']} variants"
            );
        }

        $this->command->newLine();
        $this->command->info('🎉 Product Variants Import Complete!');
        $this->command->table(
            ['Metric', 'Count'],
            [
                ['Systems Processed', $totalStats['systems']],
                ['Files Imported', $totalStats['files']],
                ['Products Created', $totalStats['products']],
                ['Variants Created', $totalStats['variants']],
                ['Attributes Created', $totalStats['attributes']],
                ['Rows Skipped', $totalStats['skipped']],
            ]
        );
    }
}
