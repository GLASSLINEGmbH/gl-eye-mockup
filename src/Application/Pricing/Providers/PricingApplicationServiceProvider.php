<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Pricing\CommandHandlers\UpdatePriceHandler;
use Src\Application\Pricing\Commands\UpdatePriceCommand;
use Src\Application\Pricing\Queries\GetAllPriceListsQuery;
use Src\Application\Pricing\Queries\GetPriceListDetailQuery;
use Src\Application\Pricing\QueryHandlers\GetAllPriceListsHandler;
use Src\Application\Pricing\QueryHandlers\GetPriceListDetailHandler;

final class PricingApplicationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerCommandHandlers();
        $this->registerQueryHandlers();
    }

    protected function registerCommandHandlers(): void
    {
        $commandBus = app(CommandBusContract::class);
        $commandBus->register([
            UpdatePriceCommand::class => UpdatePriceHandler::class,
        ]);
    }

    protected function registerQueryHandlers(): void
    {
        $queryBus = app(QueryBusContract::class);
        $queryBus->register([
            GetPriceListDetailQuery::class => GetPriceListDetailHandler::class,
            GetAllPriceListsQuery::class => GetAllPriceListsHandler::class,
        ]);
    }
}
