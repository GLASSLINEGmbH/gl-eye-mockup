<?php

declare(strict_types=1);

namespace Src\Application\Workspace\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Workspace\CommandHandlers\SetActiveWorkspaceHandler;
use Src\Application\Workspace\Commands\SetActiveWorkspaceCommand;
use Src\Application\Workspace\Queries\GetAllWorkspacesQuery;
use Src\Application\Workspace\QueryHandlers\GetAllWorkspacesHandler;

final class WorkspaceApplicationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerQueryHandlers();
        $this->registerCommandHandlers();
    }

    protected function registerQueryHandlers(): void
    {
        $queryBus = app(QueryBusContract::class);
        $queryBus->register([
            GetAllWorkspacesQuery::class => GetAllWorkspacesHandler::class,
        ]);
    }

    protected function registerCommandHandlers(): void
    {
        $commandBus = app(CommandBusContract::class);
        $commandBus->register([
            SetActiveWorkspaceCommand::class => SetActiveWorkspaceHandler::class,
        ]);
    }
}
