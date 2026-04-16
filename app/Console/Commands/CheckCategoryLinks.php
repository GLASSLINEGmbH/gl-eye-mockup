<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Catalog\Entities\Collection;

class CheckCategoryLinks extends Command
{
    protected $signature = 'catalog:check-links';

    protected $description = 'Check category-collection links';

    public function handle()
    {
        $collections = Collection::all();

        $this->info('Category-Collection Links:');
        $this->newLine();

        foreach ($collections as $collection) {
            $categoryCount = $collection->componentCategories()->count();
            $this->info("{$collection->name}: {$categoryCount} categories");
        }

        $this->newLine();

        // Check CORE specifically
        $core = Collection::where('slug', 'core')->first();
        if ($core) {
            $this->info('CORE Categories:');
            foreach ($core->componentCategories as $cat) {
                $this->line("  - {$cat->name}");
            }
        }

        $this->newLine();

        // Check HYBRID
        $hybrid = Collection::where('slug', 'hybrid')->first();
        if ($hybrid) {
            $this->info('HYBRID Categories:');
            foreach ($hybrid->componentCategories as $cat) {
                $this->line("  - {$cat->name}");
            }
        }

        return 0;
    }
}
