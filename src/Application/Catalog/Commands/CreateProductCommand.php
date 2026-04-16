<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Commands;

use Src\Domain\Catalog\Enums\ProductType;

final readonly class CreateProductCommand
{
    public function __construct(
        public string $name,
        public string $slug,
        public ProductType $productType,
        public array $translations,
        public ?string $description = null,
        public ?string $skuPrefix = null,
        public ?string $mainImagePath = null,
        public array $categoryIds = [],
        public array $collectionIds = [],
        public bool $active = true,
        public bool $featured = false,
    ) {}
}
