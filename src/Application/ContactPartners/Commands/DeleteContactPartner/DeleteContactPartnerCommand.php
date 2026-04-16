<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Commands\DeleteContactPartner;

use Src\Application\Bus\Command;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;

/**
 * Command to delete a contact partner.
 */
final readonly class DeleteContactPartnerCommand extends Command
{
    public function __construct(
        public ContactPartnerId $contactPartnerId,
    ) {}
}
