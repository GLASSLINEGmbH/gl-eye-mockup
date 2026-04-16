<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Events;

final readonly class CustomerCreated
{
    public function __construct(
        public int $customerId,
        public ?string $email = null,
        public ?string $name = null,
        public ?string $company = null
    ) {}
}
