<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\MapShape;
use Src\Domain\Users\Entities\User;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

final class BackfillShapesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maps:backfill-shapes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill map shapes for visits (Internal = Hexagon, External = Triangle)';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Starting backfill of map shapes...');

        // 1. Update is_external on all visits based on the user's role (bulk update via subquery)
        $this->info('Updating is_external flag on visits...');
        
        // Get IDs of external sales reps
        $externalUserIds = User::whereHas('roles', fn ($q) => $q->where('name', 'External Sales Representative'))
            ->pluck('id')
            ->toArray();

        if (! empty($externalUserIds)) {
            $updated = MapVisit::whereIn('user_id', $externalUserIds)
                ->where('is_external', false)
                ->update(['is_external' => true]);
            $this->line("  → Set is_external=1 on {$updated} visits for " . count($externalUserIds) . " external users");

            // Also ensure internal visits are correctly marked
            $fixed = MapVisit::whereNotIn('user_id', $externalUserIds)
                ->where('is_external', true)
                ->update(['is_external' => false]);
            if ($fixed > 0) {
                $this->line("  → Fixed {$fixed} incorrectly marked external visits");
            }
        } else {
            $this->line('  → No external sales reps found, skipping');
        }

        // 2. Refresh map data for each visited customer (chunked)
        $this->info('Updating map data shapes for customers...');
        $customerCount = 0;
        Customer::whereHas('mapData')->chunkById(200, function ($customers) use (&$customerCount) {
            foreach ($customers as $customer) {
                $latestVisit = MapVisit::where('visitable_type', Customer::class)
                    ->where('visitable_id', $customer->id)
                    ->orderByDesc('visited_at')
                    ->first();

                if ($latestVisit) {
                    $shape = $this->determineShape($latestVisit);
                    $customer->mapData()->update(['map_shape' => $shape]);
                    $customerCount++;
                }
            }
        });
        $this->line("  → Updated {$customerCount} customer map shapes");

        // 3. Refresh map data for each visited lead (chunked)
        $this->info('Updating map data shapes for leads...');
        $leadCount = 0;
        Lead::whereHas('mapData')->chunkById(200, function ($leads) use (&$leadCount) {
            foreach ($leads as $lead) {
                $latestVisit = MapVisit::where('visitable_type', Lead::class)
                    ->where('visitable_id', $lead->id)
                    ->orderByDesc('visited_at')
                    ->first();

                if ($latestVisit) {
                    $shape = $this->determineShape($latestVisit);
                    $lead->mapData()->update(['shape' => $shape]);
                    $leadCount++;
                }
            }
        });
        $this->line("  → Updated {$leadCount} lead map shapes");

        $this->info('Backfill complete!');
    }

    /**
     * Determine the shape based on visit age and seller type.
     * Circle = unvisited, Triangle = external (recent), Hexagon = internal (recent), Square = >1 year old.
     */
    private function determineShape(MapVisit $visit): string
    {
        if (! $visit->visited_at) {
            return MapShape::Circle->value;
        }

        if ($visit->visited_at->lt(now()->subYear())) {
            return MapShape::Square->value;
        }

        return $visit->is_external ? MapShape::Triangle->value : MapShape::Hexagon->value;
    }
}
