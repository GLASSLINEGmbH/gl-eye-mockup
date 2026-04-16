<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Commands\CreateContactPartner;

use Src\Application\Bus\Command;
use Src\Application\ContactPartners\Data\CreateContactPartnerData;

/**
 * Command to create a new contact partner.
 */
final readonly class CreateContactPartnerCommand extends Command
{
    public function __construct(
        public CreateContactPartnerData $data,
    ) {}
}
