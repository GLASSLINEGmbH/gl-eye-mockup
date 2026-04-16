<?php

declare(strict_types=1);

namespace App\Console\Commands\Territories;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class AssignRegionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'territories:assign-regions {--chunk=1000 : The number of records to process at once}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign regions to existing customer addresses based on postal codes or country.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Starting region assignment for customer addresses...');

        $chunkSize = (int) $this->option('chunk');
        $total = DB::table('customer_addresses')->count();
        $bar = $this->output->createProgressBar($total);

        DB::table('customer_addresses')->orderBy('id')->chunk($chunkSize, function ($addresses) use ($bar) {
            foreach ($addresses as $address) {
                $regionId = $this->determineRegionId($address);

                if ($regionId !== null && $regionId !== $address->region_id) {
                    DB::table('customer_addresses')
                        ->where('id', $address->id)
                        ->update(['region_id' => $regionId, 'updated_at' => now()]);
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info('Region assignment completed successfully.');
    }

    /**
     * Determine the region ID for the given address.
     */
    private function determineRegionId(object $address): ?int
    {
        // 1. Try matching by postal code range
        if ($address->postal_code) {
            $regionId = DB::table('postal_codes')
                ->join('regions', 'postal_codes.region_id', '=', 'regions.id')
                ->where('regions.country_id', $address->country_id)
                ->where('postal_codes.start_code', '<=', $address->postal_code)
                ->where('postal_codes.end_code', '>=', $address->postal_code)
                ->value('postal_codes.region_id');

            if ($regionId) {
                return (int) $regionId;
            }
        }

        // 2. Try matching by country for whole-country regions
        $regionId = DB::table('regions')
            ->where('country_id', $address->country_id)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('postal_codes')
                    ->whereColumn('postal_codes.region_id', 'regions.id');
            })
            ->value('id');

        return $regionId ? (int) $regionId : null;
    }
}
