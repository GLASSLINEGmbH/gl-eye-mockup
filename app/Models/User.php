<?php

namespace App\Models;

use Src\Domain\Users\Entities\User as DomainUser;

/**
 * User model alias for Laravel's authentication system.
 *
 * This extends the Domain User entity to maintain compatibility
 * with Laravel's authentication and authorization systems.
 */
class User extends DomainUser
{
    // All functionality is inherited from Domain User
}
