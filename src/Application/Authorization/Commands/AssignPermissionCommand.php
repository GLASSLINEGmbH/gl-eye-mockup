<?php

declare(strict_types=1);

namespace Src\Application\Authorization\Commands;

final readonly class AssignPermissionCommand
{
    public function __construct(
        public int $permissionId,
        public string $assignableType, // 'role', 'department', 'user'
        public int $assignableId,
        public bool $granted
    ) {}
}
