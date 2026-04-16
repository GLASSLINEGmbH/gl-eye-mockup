<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Commands\UpdateContactPartner;

use Src\Application\Bus\Command;
use Src\Application\ContactPartners\Data\UpdateContactPartnerData;

/**
 * Command to update an existing contact partner.
 */
final readonly class UpdateContactPartnerCommand extends Command
{
    public function __construct(
        public UpdateContactPartnerData $data,
    ) {}
}
