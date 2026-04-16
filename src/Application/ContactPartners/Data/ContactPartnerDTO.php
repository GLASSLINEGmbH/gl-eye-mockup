<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Data;

use Src\Domain\ContactPartners\Entities\ContactPartner;

/**
 * Data transfer object representing a contact partner for API/view consumption.
 */
final readonly class ContactPartnerDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public int $workspaceId,
        public ?string $title,
        public ?string $phone,
        public ?string $email,
        public ?string $fax,
        public ?string $imagePath,
        public ?string $imageUrl,
        public ?int $userId,
        public string $displayName,
        public ?string $createdAt,
        public ?string $updatedAt,
    ) {}

    /**
     * Create from domain entity.
     */
    public static function fromEntity(ContactPartner $contactPartner): self
    {
        return new self(
            id: $contactPartner->id,
            name: $contactPartner->name,
            workspaceId: $contactPartner->workspace_id,
            title: $contactPartner->title,
            phone: $contactPartner->phone,
            email: $contactPartner->email,
            fax: $contactPartner->fax,
            imagePath: $contactPartner->image_path,
            imageUrl: $contactPartner->image_url,
            userId: $contactPartner->user_id,
            displayName: $contactPartner->display_name,
            createdAt: $contactPartner->created_at?->format('Y-m-d H:i:s'),
            updatedAt: $contactPartner->updated_at?->format('Y-m-d H:i:s'),
        );
    }
}
