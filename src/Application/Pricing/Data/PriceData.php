<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Spatie\LaravelData\Data;

final class PriceData extends Data
{
    public function __construct(
        public int $id,
        public int $variant_id,
        public string $amount,
        public ?string $minimum_price,
        public int $min_quantity,
        public bool $active,
        public VariantData $variant,
        public ?UomData $uom,
    ) {}
}
