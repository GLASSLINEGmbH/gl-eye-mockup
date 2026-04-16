<?php

declare(strict_types=1);

namespace App\Console\Commands\Maps;

use Illuminate\Console\Command;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Services\ColorDeterminationService;

class CacheMarkerColors extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maps:cache-colors';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cache marker colors for all customers and leads';

    /**
     * Execute the console command.
     */
    public function handle(ColorDeterminationService $colorService): int
    {
        $this->info('Caching marker colors...');

        // Process Customers
        $this->info('Processing customers...');
        Customer::query()
            ->whereHas('mapData')
            ->with(['metrics', 'yearlyRevenues'])
            ->chunk(100, function ($customers) use ($colorService) {
                foreach ($customers as $customer) {
                    $revenueByYear = $customer->yearlyRevenues
                        ->pluck('revenue', 'year')
                        ->map(fn ($val) => (float) $val)
                        ->toArray();

                    $colors = $colorService->determineColors(
                        (int) ($customer->metrics->total_orders ?? 0),
                        $revenueByYear,
                        (bool) $customer->lead_id
                    );

                    \DB::table('customer_map_data')
                        ->where('customer_id', $customer->id)
                        ->update(['cached_colors' => json_encode($colors)]);
                }
            });

        // Process Leads
        $this->info('Processing leads...');
        Lead::query()
            ->whereHas('mapData')
            ->chunk(500, function ($leads) use ($colorService) {
                foreach ($leads as $lead) {
                    $colors = $colorService->determineLeadColor();

                    \DB::table('lead_map_data')
                        ->where('lead_id', $lead->id)
                        ->update([
                            'cached_colors' => json_encode($colors),
                            'shape' => 'triangle',
                        ]);
                }
            });

        $this->info('Done!');

        return 0;
    }
}
