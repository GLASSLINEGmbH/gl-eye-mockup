<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Commands;

final readonly class UpdatePriceListCommand
{
    public function __construct(
        public int $priceListId,
        public int $workspace_id,
        public string $name,
        public string $currency,
        public bool $is_default,
        public bool $active,
    ) {}
}
