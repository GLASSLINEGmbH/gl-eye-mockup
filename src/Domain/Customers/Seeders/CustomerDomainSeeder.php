<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Seeders;

use Illuminate\Database\Seeder;

class CustomerDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🛒 Seeding Customers domain...');

        $this->call(IndustrySeeder::class);
        $this->call(CustomerTypeSeeder::class);
        $this->call(CustomerSeeder::class);

        $this->command->newLine();
        $this->command->info('✓ Customers domain seeded successfully');
    }
}
