<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

final readonly class GetMapPointDetailsQuery
{
    public function __construct(
        public int $id,
        public string $type // 'customer' | 'lead'
    ) {}
}
