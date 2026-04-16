<?php

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Enums\CategoryType;

class SortCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Sorting Component Categories...');

        // 1. Reset all component categories to 999 (bottom)
        Category::where('type', CategoryType::ComponentType)->update(['sort' => 999]);

        // 2. Define specific order (matching user screenshot)
        // Map: Name in DB => Sort Order
        $order = [
            'Tragprofil' => ['sort' => 10, 'image' => '/images/component-categories/support-profile.png'],
            'Montageset für Glas' => ['sort' => 20, 'image' => '/images/component-categories/glass-installation-kit.png'],
            'Vorgefertigte Ecke' => ['sort' => 30, 'image' => '/images/component-categories/prefabricated-corner.png'],
            'Abdeckprofil' => ['sort' => 40, 'image' => '/images/component-categories/cover-profile.png'],
            'Abschlussblende' => ['sort' => 50, 'image' => '/images/component-categories/end-plate.png'],
            'Oberflächenveredelung' => ['sort' => 60, 'image' => null], // No image yet
            'Handlauf' => ['sort' => 70, 'image' => '/images/component-categories/handrail.png'],
            'Handlauf Zubehör' => ['sort' => 80, 'image' => '/images/component-categories/handrail-accessory.png'],
            'Montagezubehör' => ['sort' => 90, 'image' => '/images/component-categories/installation-accessory.png'],
            'Montagezubehoer' => ['sort' => 90, 'image' => '/images/component-categories/installation-accessory.png'],
            'Bauanschlusselement' => ['sort' => 100, 'image' => '/images/component-categories/connection-element.png'],
        ];

        foreach ($order as $name => $data) {
            $category = Category::where('type', CategoryType::ComponentType)
                ->where('name', $name)
                ->first();

            if ($category) {
                $updateData = ['sort' => $data['sort']];
                if ($data['image']) {
                    $updateData['image_path'] = $data['image'];
                }

                $category->update($updateData);
                $this->command->info("Updated '{$name}' to sort order {$data['sort']}");
            } else {
                $this->command->warn("Category '{$name}' not found in DB.");
            }
        }
    }
}
