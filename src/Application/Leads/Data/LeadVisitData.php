<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadVisitData extends Data
{
    public function __construct(
        public int $id,
        public ?string $url,
        #[MapInputName('page_title')]
        public ?string $pageTitle,
        #[MapInputName('referer_url')]
        public ?string $refererUrl,
        #[MapInputName('referer_medium')]
        public ?string $refererMedium,
        #[MapInputName('referer_source')]
        public ?string $refererSource,
        #[MapInputName('session_guid')]
        public ?string $sessionGuid,
        #[MapInputName('started_at')]
        public ?string $startedAt,
        #[MapInputName('duration_seconds')]
        public int $durationSeconds,
    ) {}
}
