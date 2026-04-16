<?php

declare(strict_types=1);

namespace Src\Application\Authorization\Commands;

final readonly class CreateRoleCommand
{
    public function __construct(
        public string $name,
        public ?string $description = null,
        public bool $isSystem = false
    ) {}
}
