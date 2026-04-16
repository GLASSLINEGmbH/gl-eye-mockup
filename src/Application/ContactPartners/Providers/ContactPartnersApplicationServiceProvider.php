<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\ContactPartners\Commands\CreateContactPartner\CreateContactPartnerCommand;
use Src\Application\ContactPartners\Commands\CreateContactPartner\CreateContactPartnerHandler;
use Src\Application\ContactPartners\Commands\DeleteContactPartner\DeleteContactPartnerCommand;
use Src\Application\ContactPartners\Commands\DeleteContactPartner\DeleteContactPartnerHandler;
use Src\Application\ContactPartners\Commands\UpdateContactPartner\UpdateContactPartnerCommand;
use Src\Application\ContactPartners\Commands\UpdateContactPartner\UpdateContactPartnerHandler;
use Src\Application\ContactPartners\Queries\GetContactPartner\GetContactPartnerHandler;
use Src\Application\ContactPartners\Queries\GetContactPartner\GetContactPartnerQuery;
use Src\Application\ContactPartners\Queries\GetContactPartnerInitialData\GetContactPartnerInitialDataHandler;
use Src\Application\ContactPartners\Queries\GetContactPartnerInitialData\GetContactPartnerInitialDataQuery;
use Src\Application\ContactPartners\Queries\ListContactPartners\ListContactPartnersHandler;
use Src\Application\ContactPartners\Queries\ListContactPartners\ListContactPartnersQuery;

/**
 * Service provider for the ContactPartners application layer.
 *
 * Registers command and query handlers with the bus.
 */
final class ContactPartnersApplicationServiceProvider extends ServiceProvider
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
            CreateContactPartnerCommand::class => CreateContactPartnerHandler::class,
            UpdateContactPartnerCommand::class => UpdateContactPartnerHandler::class,
            DeleteContactPartnerCommand::class => DeleteContactPartnerHandler::class,
        ]);
    }

    protected function registerQueryHandlers(): void
    {
        $queryBus = app(QueryBusContract::class);
        $queryBus->register([
            GetContactPartnerQuery::class => GetContactPartnerHandler::class,
            ListContactPartnersQuery::class => ListContactPartnersHandler::class,
            GetContactPartnerInitialDataQuery::class => GetContactPartnerInitialDataHandler::class,
        ]);
    }
}
