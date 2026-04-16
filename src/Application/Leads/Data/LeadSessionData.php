<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadSessionData extends Data
{
    public function __construct(
        public int $id,
        #[MapInputName('session_guid')]
        public ?string $sessionGuid,
        #[MapInputName('started_at')]
        public ?string $startedAt,
        #[MapInputName('last_activity_at')]
        public ?string $lastActivityAt,
        #[MapInputName('duration_seconds')]
        public int $durationSeconds,
        public int $clicks,
        #[MapInputName('referer_url')]
        public ?string $refererUrl,
        public ?string $campaign,
        public ?string $language,
    ) {}
}
