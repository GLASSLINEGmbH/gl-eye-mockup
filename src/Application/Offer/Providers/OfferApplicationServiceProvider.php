<?php

declare(strict_types=1);

namespace Src\Application\Offer\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Offer\CommandHandlers\AddCustomProductToOfferHandler;
use Src\Application\Offer\CommandHandlers\AddOfferItemHandler;
use Src\Application\Offer\CommandHandlers\CreateOfferHandler;
use Src\Application\Offer\CommandHandlers\DeleteOfferHandler;
use Src\Application\Offer\CommandHandlers\RemoveOfferItemHandler;
use Src\Application\Offer\CommandHandlers\UpdateOfferHandler;
use Src\Application\Offer\CommandHandlers\UpdateOfferItemHandler;
use Src\Application\Offer\CommandHandlers\UpdateOfferStepHandler;
use Src\Application\Offer\Commands\AddCustomProductToOfferCommand;
use Src\Application\Offer\Commands\AddOfferItemCommand;
use Src\Application\Offer\Commands\CreateOfferCommand;
use Src\Application\Offer\Commands\DeleteOfferCommand;
use Src\Application\Offer\Commands\RemoveOfferItemCommand;
use Src\Application\Offer\Commands\UpdateOfferCommand;
use Src\Application\Offer\Commands\UpdateOfferItemCommand;
use Src\Application\Offer\Commands\UpdateOfferStepCommand;
use Src\Application\Offer\Queries\GetAllOffersQuery;
use Src\Application\Offer\Queries\GetOfferDetailQuery;
use Src\Application\Offer\Queries\GetOfferTemplatesQuery;
use Src\Application\Offer\Queries\GetOfferWizardInitialDataQuery;
use Src\Application\Offer\QueryHandlers\GetAllOffersHandler;
use Src\Application\Offer\QueryHandlers\GetOfferDetailHandler;
use Src\Application\Offer\QueryHandlers\GetOfferTemplatesHandler;
use Src\Application\Offer\QueryHandlers\GetOfferWizardInitialDataHandler;

final class OfferApplicationServiceProvider extends ServiceProvider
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
            CreateOfferCommand::class => CreateOfferHandler::class,
            UpdateOfferCommand::class => UpdateOfferHandler::class,
            DeleteOfferCommand::class => DeleteOfferHandler::class,
            AddOfferItemCommand::class => AddOfferItemHandler::class,
            AddCustomProductToOfferCommand::class => AddCustomProductToOfferHandler::class,
            UpdateOfferItemCommand::class => UpdateOfferItemHandler::class,
            RemoveOfferItemCommand::class => RemoveOfferItemHandler::class,
            UpdateOfferStepCommand::class => UpdateOfferStepHandler::class,
        ]);
    }

    protected function registerQueryHandlers(): void
    {
        $queryBus = app(QueryBusContract::class);
        $queryBus->register([
            GetAllOffersQuery::class => GetAllOffersHandler::class,
            GetOfferDetailQuery::class => GetOfferDetailHandler::class,
            GetOfferTemplatesQuery::class => GetOfferTemplatesHandler::class,
            GetOfferWizardInitialDataQuery::class => GetOfferWizardInitialDataHandler::class,
        ]);
    }
}
