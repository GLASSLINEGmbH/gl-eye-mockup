<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Src\Application\Maps\Queries\GetVisitDetailsQuery;
use Src\Domain\Maps\Entities\MapVisit;

final readonly class GetVisitDetailsHandler
{
    public function handle(GetVisitDetailsQuery $query): MapVisit
    {
        return MapVisit::with([
            'visitable', // Customer or Lead
            'user', // Creator
            'participants', // Internal participants (users)
            'industry', // Industry
        ])->findOrFail($query->visitId);
    }
}
