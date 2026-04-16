<?php

declare(strict_types=1);

namespace Src\Application\Maps\Commands;

use Src\Domain\Maps\Enums\VisitType;

final readonly class UpdateVisitCommand
{
    public function __construct(
        public int $visitId,
        public int $userId,
        public \DateTimeInterface $visitedAt,
        public ?\DateTimeInterface $visitedUntil,
        public ?string $protocol,
        public ?string $externalParticipants,
        public ?array $participants,
        public ?int $industryId,
        public bool $boxGiven,
        public ?array $boxTypes,
        public VisitType $visitType,
    ) {}
}
