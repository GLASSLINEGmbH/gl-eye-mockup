<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Enums;

/**
 * Standard permission actions used in policies.
 */
enum PermissionAction: string
{
    case ViewAny = 'viewAny';
    case View = 'view';
    case Create = 'create';
    case Update = 'update';
    case Delete = 'delete';
    case Restore = 'restore';
    case ForceDelete = 'forceDelete';
}
