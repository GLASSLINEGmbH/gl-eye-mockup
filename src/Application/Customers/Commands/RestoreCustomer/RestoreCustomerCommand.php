<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\RestoreCustomer;

final readonly class RestoreCustomerCommand
{
    public function __construct(
        public int $customerId
    ) {}
}
