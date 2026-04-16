<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Customers\Entities\Customer;

class DistributedCustomerSeeder extends Seeder
{
    private const CUSTOMERS_PER_WORKSPACE = 1000;

    private const BATCH_SIZE = 100;

    /**
     * Run the database seeds.
     *
     * This seeder creates customers distributed across all workspaces.
     */
    public function run(): void
    {
        $this->command->info('Starting distributed customer seeding...');

        $startTime = microtime(true);

        // Get all workspace IDs
        $workspaceIds = \Illuminate\Support\Facades\DB::table('workspaces')->pluck('id')->toArray();

        if (empty($workspaceIds)) {
            $this->command->error('No workspaces found. Please seed workspaces first.');

            return;
        }

        // Get reference data
        $customerTypeIds = \Illuminate\Support\Facades\DB::table('customer_types')->pluck('id')->toArray();
        $industryIds = \Illuminate\Support\Facades\DB::table('industries')->pluck('id')->toArray();
        $countryIds = \Illuminate\Support\Facades\DB::table('countries')->pluck('id')->toArray();

        $totalCustomers = count($workspaceIds) * self::CUSTOMERS_PER_WORKSPACE;

        $this->command->info("Creating {$totalCustomers} customers across ".count($workspaceIds).' workspaces');
        $this->command->info('- '.self::CUSTOMERS_PER_WORKSPACE.' customers per workspace');

        // Disable model events for performance
        Customer::unsetEventDispatcher();

        $bar = $this->command->getOutput()->createProgressBar($totalCustomers);
        $bar->start();

        $customersCreated = 0;

        foreach ($workspaceIds as $workspaceId) {
            $chunks = ceil(self::CUSTOMERS_PER_WORKSPACE / self::BATCH_SIZE);

            for ($chunk = 0; $chunk < $chunks; $chunk++) {
                $remainingCustomers = self::CUSTOMERS_PER_WORKSPACE - ($chunk * self::BATCH_SIZE);
                $batchSize = min(self::BATCH_SIZE, $remainingCustomers);

                Customer::factory()
                    ->count($batchSize)
                    ->create([
                        'workspace_id' => $workspaceId,
                        'customer_type_id' => ! empty($customerTypeIds) ? $customerTypeIds[array_rand($customerTypeIds)] : null,
                        'industry_id' => ! empty($industryIds) ? $industryIds[array_rand($industryIds)] : null,
                        'country_id' => ! empty($countryIds) ? $countryIds[array_rand($countryIds)] : null,
                    ]);

                $customersCreated += $batchSize;
                $bar->advance($batchSize);

                // Free memory
                if ($chunk % 10 === 0) {
                    gc_collect_cycles();
                }
            }
        }

        $bar->finish();
        $this->command->newLine();

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        $totalInDb = Customer::count();

        $this->command->info('✅ Distributed customer seeding completed!');
        $this->command->info("📊 Customers created: {$customersCreated}");
        $this->command->info("📊 Total customers in database: {$totalInDb}");
        $this->command->info("⏱️  Time taken: {$duration} seconds");
        $this->command->info('🚀 Average speed: '.round($customersCreated / $duration, 2).' customers/second');
    }
}
