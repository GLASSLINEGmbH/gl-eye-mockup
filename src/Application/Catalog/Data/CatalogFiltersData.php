<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;

class CatalogFiltersData extends Data
{
    public function __construct(
        /** @var FilterGroupData[] */
        public array $systems,
        /** @var FilterGroupData[] */
        public array $component_types,
        /** @var FilterGroupData[] */
        public array $collections,
        /** @var AttributeFilterData[] */
        public array $attributes,
    ) {}
}
