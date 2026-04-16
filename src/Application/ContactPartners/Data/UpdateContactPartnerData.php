<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Data;

/**
 * Data transfer object for updating an existing contact partner.
 */
final readonly class UpdateContactPartnerData
{
    public function __construct(
        public int $id,
        public ?string $name = null,
        public ?int $workspaceId = null,
        public ?string $title = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?string $fax = null,
        public ?string $imagePath = null,
        public ?int $userId = null,
    ) {}
}
