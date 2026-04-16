<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use Src\Application\Bus\Command;

final readonly class AddCustomProductToOfferCommand extends Command
{
    public function __construct(
        public int $offerId,
        public int $customProductId,
        public float $quantity,
        public ?float $discount = null,
        public ?string $deliveryLength = null,
    ) {}
}
