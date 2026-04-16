<?php

declare(strict_types=1);

namespace Src\Presentation\System\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Infrastructure\Maps\Jobs\GeocodeCustomerAddressJob;

final class ProductionBackfillCommand extends Command
{
    protected $signature = 'app:production-backfill
        {--step= : Run a specific step only (1-based)}
        {--dry : Preview steps without executing}';

    protected $description = 'Run all production backfill steps in order (extensible)';

    /**
     * Each step is a [label, method] pair. Add new steps here.
     */
    private array $steps = [
        [1, 'Backfill external seller roles (3 → 5)', 'backfillExternalSellerRoles'],
        [2, 'Insert Price Manager role (id 6)', 'insertPriceManagerRole'],
        [3, 'Backfill shapes + is_external on map visits', 'backfillShapesAndVisits'],
        [4, 'Assign workspaces from geocoded address country', 'assignWorkspacesFromAddress'],
        [5, 'Re-geocode customers missing map coordinates', 'regeocodeCustomersMissingCoordinates'],
        [6, 'Backfill minimum_price on prices from current amount', 'backfillMinimumPriceOnPrices'],
        [7, 'Backfill minimum_price on custom_products from unit_price', 'backfillMinimumPriceOnCustomProducts'],
        [8, 'Sync permissions and roles from config', 'syncPermissionsAndRoles'],
    ];

    public function handle(): int
    {
        $targetStep = $this->option('step') ? (int) $this->option('step') : null;
        $isDry = $this->option('dry');

        if ($isDry) {
            $this->warn('🔍 DRY RUN — no changes will be made.');
        }

        $this->info('🚀 Production Backfill Command');
        $this->newLine();

        foreach ($this->steps as [$number, $label, $method]) {
            if ($targetStep !== null && $targetStep !== $number) {
                continue;
            }

            $this->info("Step {$number}: {$label}");

            if ($isDry) {
                $this->line('  → Would execute: ' . $method . '()');
                $this->newLine();
                continue;
            }

            try {
                $this->{$method}();
                $this->info("  ✅ Done");
            } catch (\Throwable $e) {
                $this->error("  ❌ Failed: " . $e->getMessage());
                if (! $this->confirm('Continue with remaining steps?', true)) {
                    return self::FAILURE;
                }
            }
            $this->newLine();
        }

        $this->info('🏁 Backfill complete!');

        return self::SUCCESS;
    }

    /**
     * Step 1: Backfill 7 external sellers from Sales Rep (3) to External Sales Rep (5).
     */
    private function backfillExternalSellerRoles(): void
    {
        $userIds = [9, 10, 11, 12, 13, 15, 17];

        $affected = DB::table('user_roles')
            ->whereIn('user_id', $userIds)
            ->where('role_id', 3)
            ->update([
                'role_id' => 5,
                'updated_at' => now(),
            ]);

        $this->line("  → Updated {$affected} user_roles rows (expected 7)");
    }

    /**
     * Step 2: Insert "Price Manager" role (id 6) if it doesn't exist.
     */
    private function insertPriceManagerRole(): void
    {
        $exists = DB::table('roles')->where('id', 6)->exists();

        if ($exists) {
            $this->line('  → Role id 6 already exists, skipping.');
            return;
        }

        DB::table('roles')->insert([
            'id' => 6,
            'name' => 'Price Manager',
            'description' => 'Can manage pricing and minimum prices',
            'is_system' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->line('  → Inserted "Price Manager" role (id 6)');
    }

    /**
     * Step 3: Run the existing maps:backfill-shapes command.
     * This updates is_external on map_visits and sets shapes on customer/lead map data.
     */
    private function backfillShapesAndVisits(): void
    {
        $this->line('  → Calling maps:backfill-shapes...');
        $this->call('maps:backfill-shapes');
    }

    /**
     * Step 4: Re-assign customer/lead workspaces based on geocoded address country.
     */
    private function assignWorkspacesFromAddress(): void
    {
        $this->line('  → Calling app:assign-workspaces-from-address...');
        $this->call('app:assign-workspaces-from-address');
    }

    /**
     * Step 5: Re-geocode active customers that have a valid address but no map coordinates.
     * Fixes 189+ failed geocoding jobs caused by the GeocodingResult::$latitude bug.
     */
    private function regeocodeCustomersMissingCoordinates(): void
    {
        $customerIds = DB::table('customers')
            ->join('customer_addresses', function ($join) {
                $join->on('customers.id', '=', 'customer_addresses.customer_id')
                    ->where('customer_addresses.is_default', true);
            })
            ->leftJoin('customer_map_data', 'customers.id', '=', 'customer_map_data.customer_id')
            ->where('customers.status', 'active')
            ->where(function ($q) {
                $q->whereNull('customer_map_data.latitude')
                    ->orWhereNull('customer_map_data.customer_id');
            })
            ->whereNotNull('customer_addresses.street')
            ->whereNotNull('customer_addresses.city')
            ->whereNotNull('customer_addresses.postal_code')
            ->pluck('customers.id');

        $this->line("  → Found {$customerIds->count()} customers to re-geocode");

        foreach ($customerIds as $customerId) {
            GeocodeCustomerAddressJob::dispatch($customerId);
        }

        $this->line("  → Dispatched {$customerIds->count()} geocoding jobs to queue");
    }

    /**
     * Step 6: Set minimum_price = amount for all prices where minimum_price is null.
     * Uses current price as floor price for the initial rollout.
     */
    private function backfillMinimumPriceOnPrices(): void
    {
        $affected = DB::table('prices')
            ->whereNull('minimum_price')
            ->whereNotNull('amount')
            ->update(['minimum_price' => DB::raw('amount')]);

        $this->line("  → Set minimum_price = amount on {$affected} price rows");
    }

    /**
     * Step 7: Set minimum_price = unit_price for all custom_products where minimum_price is null.
     * Uses current unit_price as floor price for the initial rollout.
     */
    private function backfillMinimumPriceOnCustomProducts(): void
    {
        $affected = DB::table('custom_products')
            ->whereNull('minimum_price')
            ->whereNotNull('unit_price')
            ->update(['minimum_price' => DB::raw('unit_price')]);

        $this->line("  → Set minimum_price = unit_price on {$affected} custom_product rows");
    }

    /**
     * Step 8: Sync all permissions and roles from config/permissions.php.
     * This creates any new permissions (e.g. catalog.delete-pricing),
     * creates any new roles (e.g. Price Manager), and syncs their permission assignments.
     */
    private function syncPermissionsAndRoles(): void
    {
        $this->line('  → Running AuthorizationSeeder to sync permissions and roles...');
        $this->callSilently('db:seed', [
            '--class' => \Src\Domain\Authorization\Seeders\AuthorizationSeeder::class,
            '--force' => true,
        ]);
        $this->line('  → Permissions and roles synced from config');
    }
}
