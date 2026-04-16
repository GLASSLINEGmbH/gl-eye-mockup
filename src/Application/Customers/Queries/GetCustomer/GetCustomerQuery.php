<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\GetCustomer;

final readonly class GetCustomerQuery
{
    public function __construct(
        public int $customerId
    ) {}
}
