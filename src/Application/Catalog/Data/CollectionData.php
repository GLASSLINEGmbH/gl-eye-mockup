<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;
use Src\Domain\Catalog\Enums\CollectionType;

class CollectionData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public CollectionType $type,
        public array $translations,
        public ?string $image_path,
        public bool $active,
        public bool $featured,
        public ?int $product_count = null,
    ) {}
}
