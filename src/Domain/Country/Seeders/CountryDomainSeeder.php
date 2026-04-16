<?php

declare(strict_types=1);

namespace Src\Domain\Country\Seeders;

use Illuminate\Database\Seeder;

class CountryDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌍 Seeding Country domain...');

        $this->call(CountrySeeder::class);

        $this->command->newLine();
        $this->command->info('✓ Country domain seeded successfully');
    }
}
