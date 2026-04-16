<?php

declare(strict_types=1);

namespace Src\Application\Customers\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Customers\Queries\GetCustomerDetails\GetCustomerDetailsHandler;
use Src\Application\Customers\Queries\GetCustomerDetails\GetCustomerDetailsQuery;
use Src\Application\Customers\Queries\GetCustomerInitialData\GetCustomerInitialDataHandler;
use Src\Application\Customers\Queries\GetCustomerInitialData\GetCustomerInitialDataQuery;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersHandler;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;

final class CustomersApplicationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerQueryHandlers();
    }

    protected function registerQueryHandlers(): void
    {
        $queryBus = app(QueryBusContract::class);
        $queryBus->register([
            ListCustomersQuery::class => ListCustomersHandler::class,
            GetCustomerDetailsQuery::class => GetCustomerDetailsHandler::class,
            GetCustomerInitialDataQuery::class => GetCustomerInitialDataHandler::class,
        ]);
    }
}
