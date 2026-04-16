<?php

declare(strict_types=1);

namespace Src\Domain\Currency\Seeders;

use Illuminate\Database\Seeder;

class CurrencyDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('💰 Seeding Currency domain...');

        $this->call(CurrencySeeder::class);

        $this->command->newLine();
        $this->command->info('✓ Currency domain seeded successfully');
    }
}
