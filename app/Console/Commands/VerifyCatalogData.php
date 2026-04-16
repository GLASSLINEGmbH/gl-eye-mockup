<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Product;

class VerifyCatalogData extends Command
{
    protected $signature = 'catalog:verify';

    protected $description = 'Verify catalog data integrity';

    public function handle()
    {
        $this->info('=== Catalog Data Verification ===');
        $this->newLine();

        // Check translations
        $this->info('Category Translations:');
        $categories = Category::where('type', 'component_type')->take(5)->get();
        foreach ($categories as $cat) {
            $this->line("  {$cat->slug}:");
            $this->line('    DE: '.($cat->translations['de']['name'] ?? 'missing'));
            $this->line('    EN: '.($cat->translations['en']['name'] ?? 'missing'));
            $this->line('    FR: '.($cat->translations['fr']['name'] ?? 'missing'));
            $this->line('    IT: '.($cat->translations['it']['name'] ?? 'missing'));
            $this->line('    PL: '.($cat->translations['pl']['name'] ?? 'missing'));
            $this->line('    RU: '.($cat->translations['ru']['name'] ?? 'missing'));
            $this->line('    CS: '.($cat->translations['cs']['name'] ?? 'missing'));
            $this->line('    BG: '.($cat->translations['bg']['name'] ?? 'missing'));
            $this->line('    RO: '.($cat->translations['ro']['name'] ?? 'missing'));
            $this->line('    KA: '.($cat->translations['ka']['name'] ?? 'missing'));
        }

        $this->newLine();

        // Check product-category links
        $this->info('Product-Category Links:');
        $totalProducts = Product::count();
        $linkedProducts = DB::table('category_product')->distinct('product_id')->count('product_id');
        $this->line("  Total Products: {$totalProducts}");
        $this->line("  Products with Categories: {$linkedProducts}");
        $this->line('  Unlinked Products: '.($totalProducts - $linkedProducts));

        $this->newLine();

        // Sample product links
        $this->info('Sample Product Categories:');
        $products = Product::with('categories')->take(5)->get();
        foreach ($products as $product) {
            $categoryNames = $product->categories->pluck('name')->join(', ');
            $this->line("  {$product->name}: {$categoryNames}");
        }

        $this->newLine();

        // Check category product counts
        $this->info('Products per Category:');
        $categories = Category::where('type', 'component_type')
            ->withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(10)
            ->get();

        foreach ($categories as $cat) {
            $this->line("  {$cat->name}: {$cat->products_count} products");
        }

        return 0;
    }
}
