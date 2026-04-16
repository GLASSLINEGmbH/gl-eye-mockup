<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

final readonly class GetVisitDetailsQuery
{
    public function __construct(
        public int $visitId
    ) {}
}
