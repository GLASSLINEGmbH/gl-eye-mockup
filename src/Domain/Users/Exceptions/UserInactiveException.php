<?php

declare(strict_types=1);

namespace Src\Domain\Users\Exceptions;

use Src\Domain\Users\ValueObjects\UserId;

/**
 * Exception thrown when attempting to perform an action on an inactive user.
 */
final class UserInactiveException extends \DomainException
{
    public function __construct(UserId $userId)
    {
        parent::__construct("User with ID {$userId->value()} is inactive and cannot perform this action.");
    }
}
