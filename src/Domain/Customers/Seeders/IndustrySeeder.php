<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\Industry;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            ['code' => 'ARCH', 'name' => 'Architekten', 'description' => 'Architectural firms', 'active' => true, 'sort_order' => 1],
            ['code' => 'ENGR', 'name' => 'Ingenieurbüros', 'description' => 'Engineering offices', 'active' => true, 'sort_order' => 2],
            ['code' => 'METAL', 'name' => 'Metallbau', 'description' => 'Metal construction', 'active' => true, 'sort_order' => 3],
            ['code' => 'GLASS', 'name' => 'Glasbau', 'description' => 'Glass construction', 'active' => true, 'sort_order' => 4],
            ['code' => 'FAS', 'name' => 'Fassadenbau', 'description' => 'Facade construction', 'active' => true, 'sort_order' => 5],
            ['code' => 'GEN', 'name' => 'Generalunternehmer', 'description' => 'General contractors', 'active' => true, 'sort_order' => 6],
        ];

        foreach ($industries as $industry) {
            Industry::firstOrCreate(
                ['code' => $industry['code']],
                $industry
            );
        }

        $this->command->info('✓ Industries created');
    }
}
