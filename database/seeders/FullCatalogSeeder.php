<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FullCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding Complete Catalog...');

        $this->call(\Src\Domain\Catalog\Seeders\UnitOfMeasureSeeder::class);
        $this->call(\Src\Domain\Catalog\Seeders\SystemsAndCategoriesSeeder::class);
        $this->call(\Src\Domain\Catalog\Seeders\ProductVariantsSeeder::class);

        $this->command->newLine();
        $this->command->info('✅ Complete Catalog seeded successfully!');
    }
}
