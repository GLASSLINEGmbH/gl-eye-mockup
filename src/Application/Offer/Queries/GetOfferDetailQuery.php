<?php

declare(strict_types=1);

namespace Src\Application\Offer\Queries;

use Src\Application\Bus\Query;

final readonly class GetOfferDetailQuery extends Query
{
    public function __construct(
        public int $offerId
    ) {}
}
