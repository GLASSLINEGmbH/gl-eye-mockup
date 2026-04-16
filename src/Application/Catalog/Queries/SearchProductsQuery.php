<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Queries;

final readonly class SearchProductsQuery
{
    public function __construct(
        public ?string $searchTerm = null,
        public ?array $categoryIds = null,
        public ?array $collectionIds = null,
        public ?array $attributeFilters = null, // ['delivery_length' => ['3000', '4000']]
        public bool $activeOnly = true,
        public int $page = 1,
        public int $perPage = 50,
        public string $sortBy = 'name',
        public string $sortDirection = 'asc',
    ) {}
}
