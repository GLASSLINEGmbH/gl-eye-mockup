<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\CreateInvitation;

use Src\Application\Bus\Command;

final readonly class CreateInvitationCommand extends Command
{
    public function __construct(
        public CreateInvitationData $data,
    ) {}
}
