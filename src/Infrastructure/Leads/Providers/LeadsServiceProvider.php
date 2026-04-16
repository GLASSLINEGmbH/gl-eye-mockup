<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\Leads\Repositories\LeadCompanyRepositoryInterface;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;
use Src\Infrastructure\Leads\Repositories\EloquentLeadCompanyRepository;
use Src\Infrastructure\Leads\Repositories\EloquentLeadsRepository;

final class LeadsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeadsRepositoryInterface::class, EloquentLeadsRepository::class);
        $this->app->bind(LeadCompanyRepositoryInterface::class, EloquentLeadCompanyRepository::class);
    }

    public function boot(): void
    {
        // Routes loaded via routes/web.php => src/Presentation/LeadsManagement/routes/leads.php
        $this->commands([
            \Src\Application\Leads\Commands\AssignLeadsCommand::class,
            \Src\Application\Leads\Commands\FixWrongAssignmentsCommand::class,
        ]);
    }
}
