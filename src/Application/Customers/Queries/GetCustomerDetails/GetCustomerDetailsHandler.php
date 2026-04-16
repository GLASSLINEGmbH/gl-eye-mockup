<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\GetCustomerDetails;

use Src\Application\Bus\QueryHandler;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class GetCustomerDetailsHandler implements QueryHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(GetCustomerDetailsQuery $query): ?Customer
    {
        $customer = $this->customerRepository->findById($query->customerId);

        if ($customer) {
            $customer->load([
                'addresses.region',
                'addresses.country',
                'preference',
                'customerType',
                'industry',
                'country',
                'workspace',
                'mapData',
                'yearlyRevenues',
            ]);
        }

        return $customer;
    }
}
