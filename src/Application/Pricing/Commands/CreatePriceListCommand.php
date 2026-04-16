<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Commands;

final readonly class CreatePriceListCommand
{
    public function __construct(
        public int $workspace_id,
        public string $name,
        public string $currency,
        public bool $is_default = false,
        public bool $active = true,
    ) {}
}
