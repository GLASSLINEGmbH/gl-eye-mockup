<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\Commands;

use Src\Application\Bus\Command;

final readonly class CreateCustomProductCommand extends Command
{
    /**
     * @param  array<array{name: string, value: string, unit?: string}>  $attributes
     */
    public function __construct(
        public int $workspaceId,
        public int $createdBy,
        public string $name,
        public float $unitPrice,
        public int $uomId,
        public ?string $sku = null,
        public ?string $description = null,
        public ?string $imagePath = null,
        public array $attributes = [],
    ) {}
}
