<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Commands\DeleteContactPartner;

use Src\Application\Bus\CommandHandler;
use Src\Domain\ContactPartners\Exceptions\ContactPartnerNotFoundException;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;

/**
 * Handler for DeleteContactPartnerCommand.
 *
 * Deletes a contact partner by ID.
 */
final readonly class DeleteContactPartnerHandler implements CommandHandler
{
    public function __construct(
        private ContactPartnerRepositoryInterface $contactPartnerRepository,
    ) {}

    public function handle(DeleteContactPartnerCommand $command): void
    {
        // Check if contact partner exists
        $contactPartner = $this->contactPartnerRepository->findById($command->contactPartnerId);

        if ($contactPartner === null) {
            throw new ContactPartnerNotFoundException($command->contactPartnerId);
        }

        // Delete contact partner
        $this->contactPartnerRepository->delete($command->contactPartnerId);
    }
}
