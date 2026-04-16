<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Spatie\LaravelData\Data;

final class CustomProductPriceData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $sku,
        public string $unit_price,
        public ?string $minimum_price,
        public ?string $image_url,
        public bool $active,
        public ?UomData $uom,
    ) {}
}
