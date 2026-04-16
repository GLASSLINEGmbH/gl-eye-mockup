<?php

declare(strict_types=1);

namespace Src\Application\Maps\Commands;

use DateTimeInterface;
use Src\Domain\Maps\Enums\VisitType;

final readonly class CreateVisitCommand
{
    public function __construct(
        public int $userId,
        public int $visitableId,
        public string $visitableType,
        public DateTimeInterface $visitedAt,
        public ?DateTimeInterface $visitedUntil,
        public ?string $protocol,
        public ?string $externalParticipants,
        public ?array $participants,
        public ?int $industryId,
        public bool $boxGiven,
        public ?array $boxTypes,
        public VisitType $visitType
    ) {}
}
