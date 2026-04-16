<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Queries;

final readonly class GetPriceListDetailQuery
{
    public function __construct(
        public int $priceListId,
        public ?int $systemId = null,
        public ?int $categoryId = null,
        public int $page = 1,
        public int $perPage = 50,
    ) {}
}
