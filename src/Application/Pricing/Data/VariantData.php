<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Spatie\LaravelData\Data;

final class VariantData extends Data
{
    public function __construct(
        public int $id,
        public string $sku,
        public string $name,
        public ?string $image_url,
        public ProductData $product,
    ) {}
}
