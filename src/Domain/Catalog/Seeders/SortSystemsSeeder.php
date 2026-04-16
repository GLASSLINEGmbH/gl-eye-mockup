<?php

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Enums\CollectionType;

class SortSystemsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Sorting Glass Railing systems...');

        // Defined order: 1=Highest priority (first in list)
        $order = [
            'Balardo Hybrid Lite' => 10,
            'Balardo Hybrid' => 20,
            'Balardo Hybrid HD' => 30,
            'Balardo Core' => 40,
            'Balardo Core HD' => 50,
            'Balardo Steel' => 60,
        ];

        foreach ($order as $name => $sort) {
            $collection = Collection::where('type', CollectionType::System)
                ->where('name', $name)
                ->first();

            if ($collection) {
                $collection->update(['sort' => $sort]);
                $this->command->info("Updated {$name} to sort order {$sort}");
            } else {
                $this->command->warn("System {$name} not found.");
            }
        }
    }
}
