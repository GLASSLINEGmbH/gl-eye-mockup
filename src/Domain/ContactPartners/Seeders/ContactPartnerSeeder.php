<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\Workspace\Entities\Workspace;

class ContactPartnerSeeder extends Seeder
{
    public function run(): void
    {
        $workspaces = Workspace::where('is_active', true)->get();

        if ($workspaces->isEmpty()) {
            $this->command->warn('⚠ ContactPartners: No active workspaces found. Skipping contact partner seeding.');

            return;
        }

        // Create sample contact partners for each workspace
        foreach ($workspaces as $workspace) {
            ContactPartner::firstOrCreate(
                [
                    'name' => 'John Doe',
                    'workspace_id' => $workspace->id,
                ],
                [
                    'title' => 'Sales Manager',
                    'phone' => '+49 123 456789',
                    'email' => 'john.doe@glassline.com',
                    'fax' => '+49 123 456788',
                ]
            );

            ContactPartner::firstOrCreate(
                [
                    'name' => 'Jane Smith',
                    'workspace_id' => $workspace->id,
                ],
                [
                    'title' => 'Regional Director',
                    'phone' => '+49 123 456790',
                    'email' => 'jane.smith@glassline.com',
                ]
            );
        }

        $this->command->info('✓ ContactPartners: Sample contact partners created');
    }
}
