<?php

declare(strict_types=1);

namespace Src\Application\Maps\CommandHandlers;

use InvalidArgumentException;
use Src\Application\Maps\Commands\UpdateMapFieldsCommand;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

final readonly class UpdateMapFieldsHandler
{
    public function handle(UpdateMapFieldsCommand $command): Customer|Lead
    {
        $entity = match ($command->entityType) {
            'customer' => Customer::findOrFail($command->entityId),
            'lead' => Lead::findOrFail($command->entityId),
            default => throw new InvalidArgumentException("Invalid entity type: {$command->entityType}")
        };

        if ($command->entityType === 'customer') {
            /** @var Customer $entity */
            $mapData = $entity->mapData ?: $entity->mapData()->create();

            if ($command->mapVisited !== null) {
                $mapData->map_visited = $command->mapVisited;
            }
            if ($command->mapLastVisitedAt !== null) {
                $mapData->map_last_visited_at = $command->mapLastVisitedAt;
            }
            if ($command->mapNotes !== null) {
                $mapData->map_notes = $command->mapNotes;
            }
            $mapData->save();

            if ($command->industryId !== null) {
                $entity->industry_id = $command->industryId;
                $entity->save();
            }
        } elseif ($command->entityType === 'lead') {
            /** @var Lead $entity */
            $mapData = $entity->mapData ?: $entity->mapData()->create();

            if ($command->mapVisited !== null) {
                $mapData->visited = $command->mapVisited;
            }
            if ($command->mapLastVisitedAt !== null) {
                $mapData->last_visited_at = $command->mapLastVisitedAt;
            }
            if ($command->mapNotes !== null) {
                $mapData->notes = $command->mapNotes;
            }
            $mapData->save();
        }

        return $entity;
    }
}
