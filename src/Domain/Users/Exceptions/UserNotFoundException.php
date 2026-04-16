<?php

declare(strict_types=1);

namespace Src\Domain\Users\Exceptions;

use Src\Domain\Users\ValueObjects\UserId;

/**
 * Exception thrown when a user is not found.
 */
final class UserNotFoundException extends \DomainException
{
    public function __construct(UserId $userId)
    {
        parent::__construct("User with ID {$userId->value()} not found.");
    }
}
