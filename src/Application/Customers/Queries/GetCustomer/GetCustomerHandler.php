<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\GetCustomer;

use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Exceptions\CustomerNotFoundException;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class GetCustomerHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(GetCustomerQuery $query): Customer
    {
        $customer = $this->customerRepository->findById($query->customerId);

        if (! $customer) {
            throw CustomerNotFoundException::withId($query->customerId);
        }

        return $customer;
    }
}
