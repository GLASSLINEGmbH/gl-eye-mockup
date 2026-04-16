<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Queries;

final readonly class GetProductByIdQuery
{
    public function __construct(
        public int $productId,
    ) {}
}
