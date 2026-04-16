<?php

declare(strict_types=1);

namespace Src\Application\Maps\CommandHandlers;

use Src\Application\Maps\Commands\DeleteVisitCommand;
use Src\Domain\Maps\Entities\MapVisit;

final readonly class DeleteVisitHandler
{
    public function handle(DeleteVisitCommand $command): void
    {
        $visit = MapVisit::findOrFail($command->visitId);
        $visit->delete();
    }
}
