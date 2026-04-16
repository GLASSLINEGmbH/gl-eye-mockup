<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\CreateInvitation;

final readonly class CreateInvitationData
{
    public function __construct(
        public string $email,
        public array $payload,
        public int $expiresInDays = 7,
    ) {}
}
