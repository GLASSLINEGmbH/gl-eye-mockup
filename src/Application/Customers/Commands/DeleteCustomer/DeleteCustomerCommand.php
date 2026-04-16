<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\DeleteCustomer;

final readonly class DeleteCustomerCommand
{
    public function __construct(
        public int $customerId
    ) {}
}
