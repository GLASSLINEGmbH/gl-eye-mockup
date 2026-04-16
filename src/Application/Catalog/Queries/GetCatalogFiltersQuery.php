<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Queries;

final readonly class GetCatalogFiltersQuery
{
    public function __construct(
        public ?array $selectedCategoryIds = null,
        public ?array $selectedCollectionIds = null,
        public ?array $selectedAttributeFilters = null,
    ) {}
}
