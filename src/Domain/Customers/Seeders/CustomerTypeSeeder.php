<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\CustomerType;

class CustomerTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'VIP', 'name' => 'Vip Kunden', 'description' => 'Most important customers', 'active' => true, 'sort_order' => 1],
            ['code' => 'RESELLER', 'name' => 'Handler Kunden', 'description' => 'Distributors and retailers', 'active' => true, 'sort_order' => 2],
            ['code' => 'CUSTOMER', 'name' => 'Kunden', 'description' => 'General customers', 'active' => true, 'sort_order' => 3],
            ['code' => 'ARCHITECT', 'name' => 'Arkitekten', 'description' => 'Architects and design firms', 'active' => true, 'sort_order' => 4],
        ];

        foreach ($types as $type) {
            CustomerType::firstOrCreate(
                ['code' => $type['code']],
                $type
            );
        }

        $this->command->info('✓ Customer types created');
    }
}
