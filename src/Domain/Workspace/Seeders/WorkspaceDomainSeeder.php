<?php

declare(strict_types=1);

namespace Src\Domain\Workspace\Seeders;

use Illuminate\Database\Seeder;

class WorkspaceDomainSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🏢 Seeding Workspace domain...');

        $this->call(WorkspaceSeeder::class);

        $this->command->newLine();
        $this->command->info('✓ Workspace domain seeded successfully');
    }
}
