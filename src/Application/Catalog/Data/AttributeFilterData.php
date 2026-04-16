<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;

class AttributeFilterData extends Data
{
    public function __construct(
        public string $code,
        public string $name,
        /** @var FilterOptionData[] */
        public array $options,
    ) {}
}
