<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Data;

/**
 * Data transfer object for creating a new contact partner.
 */
final readonly class CreateContactPartnerData
{
    public function __construct(
        public string $name,
        public int $workspaceId,
        public ?string $title = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?string $fax = null,
        public ?string $imagePath = null,
        public ?int $userId = null,
    ) {}
}
