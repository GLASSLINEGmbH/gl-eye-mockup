<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Exceptions;

class CustomerNotFoundException extends \RuntimeException
{
    public static function withId(int $id): self
    {
        return new self("Customer with ID {$id} not found");
    }

    public static function withEmail(string $email): self
    {
        return new self("Customer with email {$email} not found");
    }
}
