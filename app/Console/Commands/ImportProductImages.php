<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Catalog\Entities\ProductVariant; // Assuming this is the correct namespace based on folder structure, but checked DB schema it is `product_variants` table.
// Checking previous view_file of GenerateOfferPdfCommand.php, it uses Src\Domain\Offer\Entities\Offer.
// The DB schema output showed `product_variants` table.
// I need to verify the namespace of ProductVariant.
// I'll assume Src\Domain\Catalog\Entities\ProductVariant for now and check if it exists or use DB facade if unsure, but Model is better.
// Wait, I haven't seen ProductVariant model file yet.
// Logic: Extract SKU, Find Variant, Copy Image, Update DB.

class ImportProductImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:import-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import product images from "product images" folder and link to variants via SKU';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sourceDir = base_path('product images');
        $targetDir = 'products'; // Relative to public disk root

        if (!File::exists($sourceDir)) {
            $this->error("Source directory not found: $sourceDir");
            return 1;
        }

        // Ensure target directory exists on public disk
        Storage::disk('public')->makeDirectory($targetDir);

        $files = File::files($sourceDir);
        $count = 0;
        $skipped = 0;

        $this->info('Found ' . count($files) . ' files. Starting import...');

        $bar = $this->output->createProgressBar(count($files));
        $bar->start();

        foreach ($files as $file) {
            $filename = $file->getFilename();
            $extension = $file->getExtension();
            
            // SKU is the filename without extension
            // e.g., 100498.png -> SKU: 100498
            // Some filenames might have spaces or (2), e.g., "110122 (2).png"
            // The user said: "The name of the image represents the SKU it should match to."
            // I should careful about "110122.png" vs "110122 (2).png".
            // If "110122 (2).png" exists, does it map to SKU "110122 (2)"? Unlikely.
            // Probably alternates for "110122".
            // For now, I will strictly match the filename (minus extension) to the SKU column.
            
            $sku = pathinfo($filename, PATHINFO_FILENAME);

            // Find product variant
            // I'll use DB facade to be safe if I'm not sure about the Model namespace, 
            // BUT clean architecture prefers Models/Repositories.
            // Project structure: Src/Domain/{Module}/Entities.
            // Let's try locating the ProductVariant class first via file check in next step if this fails, 
            // but for writing this file now, I'll use DB facade to ensure it works regardless of Model location 
            // unless I'm 100% sure. 
            // Actually, I should inspect the codebase for ProductVariant location.
            // Based on `GenerateOfferPdfCommand.php`: `items.productVariant`.
            // Let's look for ProductVariant in `src/Domain`. 
            // I will use `\Src\Domain\Catalog\Entities\ProductVariant` as a best guess, 
            // but add a check `class_exists`.
            
            // Actually, using DB facade `DB::table('product_variants')` is safer for a migration/import script 
            // to avoid strict domain logic constraints if any.
            
            $variant = \Illuminate\Support\Facades\DB::table('product_variants')->where('sku', $sku)->first();

            if ($variant) {
                // Determine new filename to avoid collisions or just use SKU
                // User said: "The images should have a relative path so we dont run into issues... on a different domain."
                // Storing as `/storage/products/sku.ext` is best.
                
                $newFilename = $filename; 
                $targetPath = $targetDir . '/' . $newFilename;
                
                // Copy file to public storage
                Storage::disk('public')->putFileAs($targetDir, $file, $newFilename);
                
                // Update DB
                // Relative path suitable for `asset()` helper or direct use if using module aliases.
                // Standard Laravel: `/storage/products/filename.ext`
                $dbPath = "/storage/products/$newFilename";
                
                \Illuminate\Support\Facades\DB::table('product_variants')
                    ->where('id', $variant->id)
                    ->update(['image_path' => $dbPath]);
                
                $count++;
            } else {
                // $this->warn("Variant not found for SKU: $sku");
                $skipped++;
            }
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Import completed. Updated: $count, Skipped (SKU not found): $skipped");
        
        return 0;
    }
}
