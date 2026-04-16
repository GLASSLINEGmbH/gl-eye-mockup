<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

final class MapsDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🗺️ Seeding Maps domain...');

        // 1. Seed sample visits
        $this->call(MapVisitSeeder::class);

        // 2. Cache marker colors for all points
        $this->command->info('🎨 Caching marker colors...');
        Artisan::call('maps:cache-colors');

        $this->command->info('✓ Colors cached successfully');

        $this->command->newLine();
        $this->command->info('✓ Maps domain seeded successfully');
    }
}
