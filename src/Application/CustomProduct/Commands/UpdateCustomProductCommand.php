<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\Commands;

use Src\Application\Bus\Command;

final readonly class UpdateCustomProductCommand extends Command
{
    public function __construct(
        public int $id,
        public string $name,
        public float $unitPrice,
        public int $uomId,
        public ?string $sku = null,
        public ?string $description = null,
        public ?string $imagePath = null,
    ) {}
}
