<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use Src\Application\Bus\Command;

final readonly class UpdateOfferStepCommand extends Command
{
    public function __construct(
        public int $offerId,
        public int $step
    ) {}
}
