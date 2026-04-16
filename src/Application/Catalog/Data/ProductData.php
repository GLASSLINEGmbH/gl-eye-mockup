<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;
use Src\Domain\Catalog\Enums\ProductType;

class ProductData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public ProductType $product_type,
        public array $translations,
        public ?string $description,
        public ?string $sku_prefix,
        public ?string $main_image_path,
        public bool $active,
        public bool $featured,
        /** @var CategoryData[] */
        public array $categories,
        /** @var CollectionData[] */
        public array $collections,
        /** @var VariantData[] */
        public array $variants,
    ) {}
}
