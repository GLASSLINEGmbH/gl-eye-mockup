<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Seed the Catalog domain foundation and all product data
     */
    public function run(): void
    {
        $this->command->info('🌱 Seeding Catalog Domain...');

        $this->call(UnitOfMeasureSeeder::class);
        $this->call(SystemsAndCategoriesSeeder::class);
        $this->call(ProductVariantsSeeder::class);

        $this->command->newLine();
        $this->command->info('✅ Catalog domain seeded successfully!');
    }
}
