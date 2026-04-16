<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\GetCustomerInitialData;

use Src\Application\Bus\Query;

final readonly class GetCustomerInitialDataQuery extends Query
{
    public function __construct(
        public int $workspaceId
    ) {}
}
