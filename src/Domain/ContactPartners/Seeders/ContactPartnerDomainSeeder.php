<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Seeders;

use Illuminate\Database\Seeder;

class ContactPartnerDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👤 Seeding ContactPartners domain...');

        $this->call(ContactPartnerSeeder::class);

        $this->command->newLine();
        $this->command->info('✓ ContactPartners domain seeded successfully');
    }
}
