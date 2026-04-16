<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Commands\CreateContactPartner;

use Src\Application\Bus\CommandHandler;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;

/**
 * Handler for CreateContactPartnerCommand.
 *
 * Creates a new contact partner with the provided data.
 */
final readonly class CreateContactPartnerHandler implements CommandHandler
{
    public function __construct(
        private ContactPartnerRepositoryInterface $contactPartnerRepository,
    ) {}

    public function handle(CreateContactPartnerCommand $command): ContactPartner
    {
        $data = $command->data;

        // Create contact partner entity
        $contactPartner = new ContactPartner;
        $contactPartner->name = $data->name;
        $contactPartner->workspace_id = $data->workspaceId;
        $contactPartner->title = $data->title;
        $contactPartner->phone = $data->phone;
        $contactPartner->email = $data->email;
        $contactPartner->fax = $data->fax;
        $contactPartner->image_path = $data->imagePath;
        $contactPartner->user_id = $data->userId;

        // Persist contact partner
        $this->contactPartnerRepository->save($contactPartner);

        return $contactPartner;
    }
}
