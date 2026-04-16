<?php

declare(strict_types=1);

namespace Src\Application\Maps\Commands;

use DateTimeInterface;

final readonly class UpdateMapFieldsCommand
{
    public function __construct(
        public int $entityId,
        public string $entityType, // 'customer' or 'lead'
        public ?bool $mapVisited = null,
        public ?DateTimeInterface $mapLastVisitedAt = null,
        public ?string $mapNotes = null,
        public ?int $industryId = null
    ) {}
}
