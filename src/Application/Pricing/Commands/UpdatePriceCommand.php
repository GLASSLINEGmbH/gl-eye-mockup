<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Commands;

final readonly class UpdatePriceCommand
{
    public function __construct(
        public int $priceId,
        public ?float $amount = null,
        public ?float $minimumPrice = null,
        public ?bool $active = null,
    ) {}
}
