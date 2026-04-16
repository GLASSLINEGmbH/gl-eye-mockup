<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Queries\GetContactPartnerInitialData;

use Src\Application\Bus\Query;

final readonly class GetContactPartnerInitialDataQuery extends Query
{
    public function __construct(
        public int $workspaceId
    ) {}
}
