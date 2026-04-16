<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadReminderData extends Data
{
    public function __construct(
        public int $id,
        public string $title,
        public ?string $note,
        public string $remindAt,
        public int $notifyBeforeMinutes,
        public bool $isCompleted,
        public ?LeadUserData $user,
    ) {}
}
