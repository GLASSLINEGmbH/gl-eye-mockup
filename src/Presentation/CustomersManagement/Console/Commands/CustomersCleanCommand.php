<?php

namespace Src\Presentation\CustomersManagement\Console\Commands;

use Illuminate\Console\Command;

class CustomersCleanCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'customers:clean {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all customers and related data before reimport';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! $this->option('force')) {
            if (! $this->confirm('⚠️  This will DELETE ALL customers and their revenue data. Are you sure?')) {
                $this->info('Operation cancelled.');

                return self::FAILURE;
            }
        }

        $this->info('Starting customer cleanup...');

        // Count before deletion
        $customerCount = \Src\Domain\Customers\Entities\Customer::count();
        // Use TRUNCATE for speed and to reset auto-increment, with FK checks off
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::table('customer_yearly_revenues')->truncate();
        \DB::table('customer_map_data')->truncate();
        \DB::table('customer_addresses')->truncate();
        \DB::table('customers')->truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('✅ All customer tables truncated and ready for re-import');

        return self::SUCCESS;
    }
}
