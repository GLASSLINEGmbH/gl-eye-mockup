<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Seeders;

use Illuminate\Database\Seeder;

class OfferDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📋 Seeding Offer domain...');

        $this->call(OfferStepSeeder::class);

        $this->command->newLine();
        $this->command->info('✓ Offer domain seeded successfully');
    }
}
