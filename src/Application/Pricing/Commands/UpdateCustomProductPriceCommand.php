<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Commands;

final readonly class UpdateCustomProductPriceCommand
{
    public function __construct(
        public int $customProductId,
        public ?float $unitPrice = null,
        public ?float $minimumPrice = null,
        public ?bool $active = null,
    ) {}
}
