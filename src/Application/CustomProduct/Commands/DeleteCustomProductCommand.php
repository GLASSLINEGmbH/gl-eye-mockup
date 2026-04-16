<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\Commands;

use Src\Application\Bus\Command;

final readonly class DeleteCustomProductCommand extends Command
{
    public function __construct(
        public int $id,
    ) {}
}
