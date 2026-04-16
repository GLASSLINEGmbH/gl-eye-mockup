<?php

declare(strict_types=1);

namespace Src\Application\Offer\Queries;

use Src\Application\Bus\Query;

final readonly class GetOfferTemplatesQuery extends Query
{
    public function __construct(
        public ?string $locale = null,
        public bool $activeOnly = true,
    ) {}
}
