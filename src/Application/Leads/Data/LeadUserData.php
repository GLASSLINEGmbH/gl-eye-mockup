<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadUserData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $avatarUrl = null
    ) {}

    public static function fromModel(\Src\Domain\Users\Entities\User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            avatarUrl: $user->avatar_url
        );
    }
}
