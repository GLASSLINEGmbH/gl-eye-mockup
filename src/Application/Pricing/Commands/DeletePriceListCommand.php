<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Commands;

final readonly class DeletePriceListCommand
{
    public function __construct(
        public int $priceListId,
    ) {}
}
