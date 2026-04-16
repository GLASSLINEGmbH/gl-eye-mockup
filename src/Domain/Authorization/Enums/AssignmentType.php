<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Enums;

/**
 * Types of entities that can be assigned permissions.
 */
enum AssignmentType: string
{
    case Role = 'role';
    case Department = 'department';
    case User = 'user';
}
