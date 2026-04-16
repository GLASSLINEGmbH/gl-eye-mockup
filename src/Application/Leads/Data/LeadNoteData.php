<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadNoteData extends Data
{
    public function __construct(
        public int $id,
        public string $note,
        public ?string $createdAt, // Auto-mapped from created_at
        public ?LeadUserData $user,
    ) {}
}
