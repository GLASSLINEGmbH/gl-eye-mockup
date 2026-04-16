<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;

class VariantData extends Data
{
    public function __construct(
        public int $id,
        public int $product_id,
        public string $sku,
        public string $slug,
        public ?string $name,
        public ?string $image_path,
        public int $uom_id,
        public string $uom_code,
        public bool $active,
        /** @var VariantAttributeData[] */
        public array $selected_attributes,
        public ?array $dimensions,
        public ?float $weight,
    ) {}
}
