<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Commands\UpdateContactPartner;

use Src\Application\Bus\CommandHandler;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\ContactPartners\Exceptions\ContactPartnerNotFoundException;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;

/**
 * Handler for UpdateContactPartnerCommand.
 *
 * Updates an existing contact partner with the provided data.
 */
final readonly class UpdateContactPartnerHandler implements CommandHandler
{
    public function __construct(
        private ContactPartnerRepositoryInterface $contactPartnerRepository,
    ) {}

    public function handle(UpdateContactPartnerCommand $command): ContactPartner
    {
        $data = $command->data;
        $contactPartnerId = new ContactPartnerId($data->id);

        // Fetch existing contact partner
        $contactPartner = $this->contactPartnerRepository->findById($contactPartnerId);

        if ($contactPartner === null) {
            throw new ContactPartnerNotFoundException($contactPartnerId);
        }

        // Apply updates
        if ($data->name !== null) {
            $contactPartner->name = $data->name;
        }
        if ($data->workspaceId !== null) {
            $contactPartner->workspace_id = $data->workspaceId;
        }
        if ($data->title !== null) {
            $contactPartner->title = $data->title;
        }
        if ($data->phone !== null) {
            $contactPartner->phone = $data->phone;
        }
        if ($data->email !== null) {
            $contactPartner->email = $data->email;
        }
        if ($data->fax !== null) {
            $contactPartner->fax = $data->fax;
        }
        if ($data->imagePath !== null) {
            $contactPartner->image_path = $data->imagePath;
        }
        if ($data->userId !== null) {
            $contactPartner->user_id = $data->userId;
        }

        // Persist changes
        $this->contactPartnerRepository->save($contactPartner);

        return $contactPartner;
    }
}
