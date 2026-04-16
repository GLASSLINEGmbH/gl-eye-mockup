<?php

declare(strict_types=1);

namespace Src\Application\Maps\CommandHandlers;

use Src\Application\Maps\Commands\CreateVisitCommand;
use Src\Domain\Maps\Entities\MapVisit;

final readonly class CreateVisitHandler
{
    public function handle(CreateVisitCommand $command): MapVisit
    {
        $visit = new MapVisit;
        $visit->user_id = $command->userId;
        $visit->visitable_type = $command->visitableType;
        $visit->visitable_id = $command->visitableId;
        $visit->visited_at = $command->visitedAt;
        $visit->visited_until = $command->visitedUntil;
        $visit->protocol = $command->protocol;
        $visit->external_participants = $command->externalParticipants;
        $visit->industry_id = $command->industryId;
        $visit->box_given = $command->boxGiven;
        $visit->box_types = $command->boxTypes;
        $visit->visit_type = $command->visitType;

        $visit->save();

        if ($command->participants) {
            $visit->participants()->sync($command->participants);
        }

        // Observer will automatically update customer/lead map fields

        return $visit;
    }
}
