<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\RestoreCustomer;

use Illuminate\Database\EntityNotFoundException;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class RestoreCustomerHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(RestoreCustomerCommand $command): Customer
    {
        $customer = $this->customerRepository->findWithTrashed($command->customerId);

        if (! $customer) {
            throw new EntityNotFoundException("Customer with ID {$command->customerId} not found.");
        }

        $this->customerRepository->restore($customer);

        return $customer;
    }
}
