<?php

declare(strict_types=1);

namespace Src\Infrastructure\Shared\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Presentation\CustomersManagement\Console\Commands\AssignRegionsToCustomersCommand;
use Src\Presentation\CustomersManagement\Console\Commands\CustomersCleanCommand;
use Src\Presentation\CustomersManagement\Console\Commands\GeocodeCustomersCommand;
use Src\Presentation\CustomersManagement\Console\Commands\ImportCustomersCommand;
use Src\Presentation\LeadsManagement\Console\Commands\FindDuplicateLeadCompaniesCommand;
use Src\Presentation\LeadsManagement\Console\Commands\GeocodeAllLeadsCommand;
use Src\Presentation\LeadsManagement\Console\Commands\ImportSalesViewerLeadsCommand;
use Src\Presentation\LeadsManagement\Console\Commands\MergeDuplicateCompaniesCommand;
use Src\Presentation\LeadsManagement\Console\Commands\VerifySalesViewerItalianLeadsCommand;
use Src\Presentation\System\Console\Commands\EnsureInternationalRegionsCommand;
use Src\Presentation\System\Console\Commands\FixRegionAssignmentsCommand;
use Src\Presentation\System\Console\Commands\FixWorkspaceAssignmentsCommand;
use Src\Presentation\MapsManagement\Console\Commands\BackfillShapesCommand;
use Src\Presentation\System\Console\Commands\ProductionBackfillCommand;

class ConsoleServiceProvider extends ServiceProvider
{
    /**
     * Register the commands.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                // Leads
                GeocodeAllLeadsCommand::class,
                ImportSalesViewerLeadsCommand::class,
                FindDuplicateLeadCompaniesCommand::class,
                MergeDuplicateCompaniesCommand::class,
                VerifySalesViewerItalianLeadsCommand::class,

                // Customers
                ImportCustomersCommand::class,
                GeocodeCustomersCommand::class,
                AssignRegionsToCustomersCommand::class,
                CustomersCleanCommand::class,

                // System
                FixRegionAssignmentsCommand::class,
                FixWorkspaceAssignmentsCommand::class,
                EnsureInternationalRegionsCommand::class,

                // Maps
                BackfillShapesCommand::class,

                // Production Backfill
                ProductionBackfillCommand::class,
            ]);
        }
    }
}
