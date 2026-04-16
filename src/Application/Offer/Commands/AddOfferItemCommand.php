<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use Src\Application\Bus\Command;

final readonly class AddOfferItemCommand extends Command
{
    public function __construct(
        public int $offerId,
        public int $productVariantId,
        public float $quantity,
        public ?string $name = null,
        public ?string $uom = null,
        public ?float $discount = null,
        public ?string $deliveryLength = null,
        public ?array $variantAttributes = null,
    ) {}
}
