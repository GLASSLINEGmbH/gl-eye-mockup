<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CatalogQuickSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(\Src\Domain\Catalog\Seeders\UnitOfMeasureSeeder::class);
        $this->call(\Src\Domain\Catalog\Seeders\SystemsAndCategoriesSeeder::class);

        $this->command->info('✅ Catalog seeded!');
    }
}
