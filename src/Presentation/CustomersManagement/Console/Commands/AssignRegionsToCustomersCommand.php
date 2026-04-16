<?php

namespace Src\Presentation\CustomersManagement\Console\Commands;

use Illuminate\Console\Command;
use Src\Application\Geo\Services\RegionAssignmentService;
use Src\Domain\Customers\Entities\Customer;

class AssignRegionsToCustomersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'customers:assign-regions 
                            {--force : Force re-assignment even if customer already has a region}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign regions to customers based on their postal codes';

    private RegionAssignmentService $regionAssignmentService;

    public function __construct()
    {
        parent::__construct();
        $this->regionAssignmentService = new RegionAssignmentService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🗺️  Assigning regions to customers based on postal codes...');
        $this->newLine();

        $force = $this->option('force');

        // Get all customers with addresses
        $query = Customer::with(['addresses' => function ($query) {
            $query->where('is_default', true);
        }]);

        // If not forcing, only get customers without regions
        if (! $force) {
            $query->whereDoesntHave('regions');
        }

        $customers = $query->get();
        $total = $customers->count();

        if ($total === 0) {
            $this->warn('No customers found to process.');

            return self::SUCCESS;
        }

        $this->info("Found {$total} customers to process.");
        $this->newLine();

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $stats = [
            'assigned' => 0,
            'skipped_no_address' => 0,
            'skipped_no_postal_code' => 0,
            'errors' => 0,
        ];

        foreach ($customers as $customer) {
            try {
                $address = $customer->addresses->first();

                if (! $address) {
                    $stats['skipped_no_address']++;
                    $bar->advance();

                    continue;
                }

                if (! $address->postal_code) {
                    $stats['skipped_no_postal_code']++;
                    $bar->advance();

                    continue;
                }

                // Assign region
                $regionId = $this->regionAssignmentService->assignRegionToCustomer(
                    $customer->id,
                    $address->postal_code,
                    $address->country_id
                );

                if ($regionId) {
                    $stats['assigned']++;
                } else {
                    $stats['skipped_no_postal_code']++;
                }
            } catch (\Exception $e) {
                $stats['errors']++;
                $this->error("Error processing customer {$customer->id}: ".$e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Display statistics
        $this->info('✅ Region assignment completed!');
        $this->newLine();
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Processed', $total],
                ['Regions Assigned', $stats['assigned']],
                ['Skipped (No Address)', $stats['skipped_no_address']],
                ['Skipped (No Postal Code)', $stats['skipped_no_postal_code']],
                ['Errors', $stats['errors']],
            ]
        );

        return self::SUCCESS;
    }
}
