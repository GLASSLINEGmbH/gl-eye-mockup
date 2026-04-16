<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Events;

final readonly class CustomerActivated
{
    public function __construct(
        public int $customerId
    ) {}
}
