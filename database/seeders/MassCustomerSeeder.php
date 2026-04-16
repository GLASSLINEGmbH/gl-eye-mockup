<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;

class MassCustomerSeeder extends Seeder
{
    private const CUSTOMERS_TO_CREATE = 40000;

    private const BATCH_SIZE = 1000;

    /**
     * Run the database seeds.
     *
     * This seeder creates 40,000 customers for load testing.
     * It disables model events and uses chunking for optimal performance.
     */
    public function run(): void
    {
        $this->command->info('Starting mass customer seeding ('.self::CUSTOMERS_TO_CREATE.' customers)...');

        $startTime = microtime(true);

        // Use Germany workspace (id=1)
        $germanyWorkspaceId = DB::table('workspaces')->where('name', 'Deutschland')->value('id');

        if (! $germanyWorkspaceId) {
            $this->command->error('Germany workspace not found. Please seed workspaces first.');

            return;
        }

        // Get available reference data
        $customerTypeIds = DB::table('customer_types')->pluck('id')->toArray();
        $industryIds = DB::table('industries')->pluck('id')->toArray();
        $countryIds = DB::table('countries')->pluck('id')->toArray();

        $this->command->info('Seeding customers for workspace: Deutschland (id='.$germanyWorkspaceId.')');
        $this->command->info('Reference data loaded:');
        $this->command->info('- Customer Types: '.count($customerTypeIds));
        $this->command->info('- Industries: '.count($industryIds));
        $this->command->info('- Countries: '.count($countryIds));

        // Disable model events for performance
        Customer::unsetEventDispatcher();

        $bar = $this->command->getOutput()->createProgressBar(self::CUSTOMERS_TO_CREATE);
        $bar->start();

        $chunks = ceil(self::CUSTOMERS_TO_CREATE / self::BATCH_SIZE);

        for ($chunk = 0; $chunk < $chunks; $chunk++) {
            $remainingCustomers = self::CUSTOMERS_TO_CREATE - ($chunk * self::BATCH_SIZE);
            $batchSize = min(self::BATCH_SIZE, $remainingCustomers);

            // Create customers with factory but without events
            Customer::factory()
                ->count($batchSize)
                ->create([
                    'workspace_id' => $germanyWorkspaceId,
                    'customer_type_id' => ! empty($customerTypeIds) ? $customerTypeIds[array_rand($customerTypeIds)] : null,
                    'industry_id' => ! empty($industryIds) ? $industryIds[array_rand($industryIds)] : null,
                    'country_id' => ! empty($countryIds) ? $countryIds[array_rand($countryIds)] : null,
                ]);

            $bar->advance($batchSize);

            // Free memory
            if ($chunk % 5 === 0) {
                gc_collect_cycles();
            }
        }

        $bar->finish();
        $this->command->newLine();

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        $totalCustomers = Customer::count();

        $this->command->info('✅ Mass customer seeding completed!');
        $this->command->info("📊 Total customers in database: {$totalCustomers}");
        $this->command->info("⏱️  Time taken: {$duration} seconds");
        $this->command->info('🚀 Average speed: '.round(self::CUSTOMERS_TO_CREATE / $duration, 2).' customers/second');
    }
}
