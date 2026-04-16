<?php

declare(strict_types=1);

namespace Src\Application\Customers\Services;

use Illuminate\Support\Collection;
use Src\Application\Customers\Commands\CreateCustomer\CreateCustomerCommand;
use Src\Application\Customers\Commands\CreateCustomer\CreateCustomerHandler;
use Src\Application\Customers\Commands\DeleteCustomer\DeleteCustomerCommand;
use Src\Application\Customers\Commands\DeleteCustomer\DeleteCustomerHandler;
use Src\Application\Customers\Commands\RestoreCustomer\RestoreCustomerCommand;
use Src\Application\Customers\Commands\RestoreCustomer\RestoreCustomerHandler;
use Src\Application\Customers\Commands\UpdateCustomer\UpdateCustomerCommand;
use Src\Application\Customers\Commands\UpdateCustomer\UpdateCustomerHandler;
use Src\Application\Customers\Queries\GetCustomer\GetCustomerHandler;
use Src\Application\Customers\Queries\GetCustomer\GetCustomerQuery;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersHandler;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Domain\Customers\Entities\Customer;

/**
 * Customer application service
 * Orchestrates customer operations by delegating to commands and queries
 */
final readonly class CustomerService
{
    public function __construct(
        private CreateCustomerHandler $createHandler,
        private UpdateCustomerHandler $updateHandler,
        private DeleteCustomerHandler $deleteHandler,
        private RestoreCustomerHandler $restoreHandler,
        private GetCustomerHandler $getHandler,
        private ListCustomersHandler $listHandler
    ) {}

    public function createCustomer(CreateCustomerCommand $command): Customer
    {
        return $this->createHandler->handle($command);
    }

    public function updateCustomer(UpdateCustomerCommand $command): Customer
    {
        return $this->updateHandler->handle($command);
    }

    public function deleteCustomer(int $customerId): void
    {
        $this->deleteHandler->handle(new DeleteCustomerCommand($customerId));
    }

    public function restoreCustomer(int $customerId): Customer
    {
        return $this->restoreHandler->handle(new RestoreCustomerCommand($customerId));
    }

    public function getCustomer(int $customerId): Customer
    {
        return $this->getHandler->handle(new GetCustomerQuery($customerId));
    }

    public function listCustomers(?int $workspaceId = null): Collection
    {
        return $this->listHandler->handle(new ListCustomersQuery($workspaceId));
    }

    public function listCustomersByWorkspace(int $workspaceId): Collection
    {
        return $this->listHandler->handle(new ListCustomersQuery(workspaceId: $workspaceId));
    }
}
