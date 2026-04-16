<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;

final readonly class CreateLeadCommand
{
    public function __construct(
        public int $workspaceId,
        public string $companyName,
        public ?string $contactName = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $website = null,
        public ?LeadStatus $status = LeadStatus::NEW,
        public ?LeadPriority $priority = LeadPriority::MEDIUM,
        public ?int $assignedToUserId = null,
        public ?string $street = null,
        public ?string $city = null,
        public ?string $zip = null,
        public ?string $country = null,
        public ?string $notes = null,
        public bool $manuallyCreated = true,
    ) {}
}
