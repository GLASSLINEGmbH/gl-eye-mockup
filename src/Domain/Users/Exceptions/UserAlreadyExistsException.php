<?php

declare(strict_types=1);

namespace Src\Domain\Users\Exceptions;

use Src\Domain\Users\ValueObjects\UserEmail;

/**
 * Exception thrown when a user with the given email already exists.
 */
final class UserAlreadyExistsException extends \DomainException
{
    public function __construct(UserEmail $email)
    {
        parent::__construct("A user with email {$email->value()} already exists.");
    }
}
