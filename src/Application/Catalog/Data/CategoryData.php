<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;
use Src\Domain\Catalog\Enums\CategoryType;

class CategoryData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public CategoryType $type,
        public ?int $parent_id,
        public array $translations,
        public int $sort,
        public bool $active,
        public ?int $product_count = null,
    ) {}
}
