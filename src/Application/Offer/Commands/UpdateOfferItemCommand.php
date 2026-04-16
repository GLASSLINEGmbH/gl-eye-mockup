<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use Src\Application\Bus\Command;

final readonly class UpdateOfferItemCommand extends Command
{
    public function __construct(
        public int $itemId,
        public ?float $quantity = null,
        public ?float $discount = null,
    ) {}
}
