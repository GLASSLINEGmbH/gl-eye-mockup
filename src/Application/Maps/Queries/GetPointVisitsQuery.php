<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

final readonly class GetPointVisitsQuery
{
    public function __construct(
        public int $visitableId,
        public string $visitableType
    ) {}
}
