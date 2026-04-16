<?php

namespace Src\Domain\Pricing\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Pricing\Entities\Price;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Workspace\Entities\Workspace;

class PricingSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding additional pricing lists...');

        // 1. Get Default PriceList (Deutschland) for base prices
        $defaultPL = PriceList::where('is_default', true)->with('prices')->first();
        if (! $defaultPL) {
            $this->command->warn('No default price list found. Use Catalog import/seeding first.');

            return;
        }

        // Load all base prices into memory (key by variant_id) to calculate new prices efficiently
        $basePrices = $defaultPL->prices->keyBy('variant_id');

        // 2. Get all workspaces
        $workspaces = Workspace::with(['country.currency'])->get();

        foreach ($workspaces as $workspace) {
            // For Deutschland/Germany, link to the default price list
            if ($workspace->name === 'Deutschland' || $workspace->name === 'Germany') {
                if ($defaultPL->workspace_id === null) {
                    $defaultPL->workspace_id = $workspace->id;
                    $defaultPL->save();
                    $this->command->info("Linked {$workspace->name} to Default Price List.");
                }

                continue;
            }

            // Skip if this workspace already has a price list linked
            if (PriceList::where('workspace_id', $workspace->id)->exists()) {
                $this->command->info("Skipping {$workspace->name} (Price list already exists).");

                continue;
            }

            $currency = $workspace->country?->currency?->code ?? 'EUR';

            // Create Price List for this workspace
            $priceList = PriceList::create([
                'workspace_id' => $workspace->id,
                'name' => 'Price List '.$workspace->name,
                'currency' => $currency,
                'is_default' => false,
                'active' => true,
            ]);

            $this->command->info("Generating prices for {$workspace->name} ({$currency})...");

            $newPrices = [];
            foreach ($basePrices as $variantId => $basePrice) {
                // Random multiplier 0.8 to 1.5
                $multiplier = rand(80, 150) / 100;

                $newPrices[] = [
                    'price_list_id' => $priceList->id,
                    'variant_id' => $variantId,
                    'uom_id' => $basePrice->uom_id,
                    'amount' => round($basePrice->amount * $multiplier, 2),
                    'min_quantity' => 1,
                    // Use array format for bulk insert
                    // Note: Timestamps must be manually set for insert()
                    // But standard insert doesn't set created_at/updated_at automatically?
                    // Laravel eloquent 'create' does. 'insert' is DB query builder.
                    // Let's add them or use create (slower).
                    // For 2800 items, insert is better.
                    // 'created_at' => now(), 'updated_at' => now()
                    // But now() is object. convert to string.
                ];

                // Chunk insert
                if (count($newPrices) >= 500) {
                    $this->insertPrices($newPrices);
                    $newPrices = [];
                }
            }
            if (! empty($newPrices)) {
                $this->insertPrices($newPrices);
            }
        }
    }

    private function insertPrices(array $data): void
    {
        // Add timestamps
        $now = now();
        foreach ($data as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }
        Price::insert($data);
    }
}
