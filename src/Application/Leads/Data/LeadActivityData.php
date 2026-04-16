<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadActivityData extends Data
{
    public function __construct(
        public int $id,
        public string $type, // Maps from 'type' column
        public ?array $metadata,
        #[MapInputName('old_value')]
        public ?string $oldValue,
        #[MapInputName('new_value')]
        public ?string $newValue,
        public string $createdAt,
        public ?LeadUserData $user,
    ) {}
}
