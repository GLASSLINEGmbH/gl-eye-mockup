<?php

declare(strict_types=1);

namespace Src\Infrastructure\Maps\Commands;

use Illuminate\Console\Command;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Observers\MapVisitObserver;

class SyncMapVisitsCommand extends Command
{
    protected $signature = 'maps:sync-visits {--chunk=100 : Chunk size for processing}';

    protected $description = 'Synchronize map visit status and shapes for a customers and leads based on visit history';

    public function handle(MapVisitObserver $observer): int
    {
        $this->info('Starting map visit synchronization...');
        $chunkSize = (int) $this->option('chunk');

        // Process Customers
        $this->info('Processing Customers...');
        $this->withProgressBar(Customer::query()->cursor(), function (Customer $customer) use ($observer) {
            $this->syncEntity($customer, $observer);
        });
        $this->newLine();

        // Process Leads
        $this->info('Processing Leads...');
        $this->withProgressBar(Lead::query()->cursor(), function (Lead $lead) use ($observer) {
            $this->syncEntity($lead, $observer);
        });
        $this->newLine();

        $this->info('Synchronization completed successfully.');

        return self::SUCCESS;
    }

    private function syncEntity($entity, MapVisitObserver $observer): void
    {
        // Simulate a "visit created" event effectively by calling the observer's logic directly.
        // However, the observer expects a specific MapVisit instance to derive the visitable.
        // We can cheat by creating a dummy MapVisit instance or refactoring logic.
        // A cleaner way is to manually find the latest visit and trigger the update logic.
        // But re-implementing logic duplicates code.
        // The Observer's syncMapData method is private.

        // Alternative: Use the REFLECTION to call private method? Or make it public?
        // Or refactor Observer logic to a Service.

        // For now, I'll basically copy the Observer logic here since it's simple enough and avoids breaking encapsulation or refactoring the Domain excessively right now.
        // Or better: Create a fake MapVisit attached to this entity and pass it to observer->created().
        // But observer->created() expects a persisted model usually (though strictly strict types just say MapVisit).

        // Let's create a transient MapVisit instance.
        $dummyVisit = new MapVisit([
            'visitable_type' => get_class($entity),
            'visitable_id' => $entity->id,
            'visit_type' => \Src\Domain\Maps\Enums\VisitType::OnSiteVisit, // dummy
        ]);

        // We need to call public method on Observer.
        // created() is public.
        $observer->created($dummyVisit);
    }
}
