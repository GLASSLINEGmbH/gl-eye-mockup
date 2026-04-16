<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Offer\Entities\OfferStep;

class OfferStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            [
                'step_number' => 1,
                'name' => 'Contact Partner',
                'description' => 'Select the responsible contact persons',
                'icon' => 'user-check',
                'active' => true,
            ],
            [
                'step_number' => 2,
                'name' => 'Customer Selection',
                'description' => 'Select the customer for this offer',
                'icon' => 'users',
                'active' => true,
            ],
            [
                'step_number' => 3,
                'name' => 'System Selection',
                'description' => 'Select the product system',
                'icon' => 'box',
                'active' => true,
            ],
            [
                'step_number' => 4,
                'name' => 'Items Selection',
                'description' => 'Add products and configure items',
                'icon' => 'shopping-cart',
                'active' => true,
            ],
            [
                'step_number' => 5,
                'name' => 'Summary',
                'description' => 'Review and finalize the offer',
                'icon' => 'check-circle',
                'active' => true,
            ],
        ];

        foreach ($steps as $step) {
            OfferStep::updateOrCreate(
                ['step_number' => $step['step_number']],
                $step
            );
        }

        $this->command->info('✓ Offer: Workflow steps created');
    }
}
