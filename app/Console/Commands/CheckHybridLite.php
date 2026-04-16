<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Entities\Product;
use Src\Domain\Catalog\Entities\ProductVariant;

class CheckHybridLite extends Command
{
    protected $signature = 'catalog:check-hybrid-lite';

    protected $description = 'Check Hybrid Lite system data';

    public function handle()
    {
        $hybridLite = Collection::where('slug', 'hybrid-lite')->first();

        if (! $hybridLite) {
            $this->error('Hybrid-Lite collection not found!');

            return 1;
        }

        $this->info('Hybrid-Lite Collection:');
        $this->line("  ID: {$hybridLite->id}");
        $this->line("  Name: {$hybridLite->name}");
        $this->line("  Slug: {$hybridLite->slug}");

        $variantCount = ProductVariant::where('collection_id', $hybridLite->id)->count();
        $productCount = Product::where('collection_id', $hybridLite->id)->count();

        $this->newLine();
        $this->info('Stats:');
        $this->line("  Products: {$productCount}");
        $this->line("  Variants: {$variantCount}");

        // Check categories
        $categories = $hybridLite->componentCategories;
        $this->newLine();
        $this->info('Categories linked to Hybrid-Lite: '.$categories->count());
        foreach ($categories as $cat) {
            $this->line("  - {$cat->name} ({$cat->slug})");
        }

        return 0;
    }
}
