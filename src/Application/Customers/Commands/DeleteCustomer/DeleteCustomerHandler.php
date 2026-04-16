<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\DeleteCustomer;

use Src\Domain\Customers\Exceptions\CustomerNotFoundException;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class DeleteCustomerHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(DeleteCustomerCommand $command): void
    {
        $customer = $this->customerRepository->findById($command->customerId);

        if (! $customer) {
            throw CustomerNotFoundException::withId($command->customerId);
        }

        $this->customerRepository->delete($customer);
    }
}
