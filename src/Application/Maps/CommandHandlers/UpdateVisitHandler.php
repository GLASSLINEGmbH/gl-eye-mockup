<?php

declare(strict_types=1);

namespace Src\Application\Maps\CommandHandlers;

use Src\Application\Maps\Commands\UpdateVisitCommand;
use Src\Domain\Maps\Entities\MapVisit;

final readonly class UpdateVisitHandler
{
    public function handle(UpdateVisitCommand $command): MapVisit
    {
        $visit = MapVisit::findOrFail($command->visitId);

        $visit->visited_at = $command->visitedAt;
        $visit->visited_until = $command->visitedUntil;
        $visit->protocol = $command->protocol;
        $visit->external_participants = $command->externalParticipants;
        $visit->industry_id = $command->industryId;
        $visit->box_given = $command->boxGiven;
        $visit->box_types = $command->boxTypes;
        $visit->visit_type = $command->visitType;

        $visit->save();

        if ($command->participants !== null) {
            $visit->participants()->sync($command->participants);
        }

        return $visit;
    }
}
