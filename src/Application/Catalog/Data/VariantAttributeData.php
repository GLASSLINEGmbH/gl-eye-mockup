<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;

class VariantAttributeData extends Data
{
    public function __construct(
        public string $attribute_code,
        public string $attribute_name,
        public string $value,
        public ?string $label,
        public bool $filterable,
    ) {}
}
