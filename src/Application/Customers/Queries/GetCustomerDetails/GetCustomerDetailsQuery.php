<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\GetCustomerDetails;

use Src\Application\Bus\Query;

final readonly class GetCustomerDetailsQuery extends Query
{
    public function __construct(
        public int $customerId
    ) {}
}
