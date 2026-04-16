<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;

#[MapName(SnakeCaseMapper::class)]
final class LeadData extends Data
{
    public function __construct(
        public int $id,
        public int $workspaceId,
        public ?int $leadSourceId,
        public int $companyId,
        public ?string $contactName,
        public ?string $contactEmail,
        public ?string $contactPhone,
        public LeadStatus|string $status,
        public LeadPriority|string $priority,
        public bool $isBlocked,
        public ?string $blockReason,
        public ?int $assignedToUserId,
        public ?string $assignedAt,
        public ?string $firstContactedAt,
        public bool $isConverted,
        public bool $manuallyCreated,
        public ?string $importedAt,
        public ?LeadCompanyData $company,
        // Computed/Mapped properties for UI convenience
        #[MapName('company_name')]
        public ?string $companyName = null,
        public ?string $website = null,
        /** @var LeadNoteData[]|null */
        public ?array $notes = null,
        /** @var LeadReminderData[]|null */
        public ?array $reminders = null,
        /** @var LeadFileData[]|null */
        public ?array $files = null,
        public ?LeadInteractionData $interaction = null,
        /** @var LeadUserData[]|null */
        public ?array $assignedUsers = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null
    ) {
        // Automatically populate from company if present
        if ($this->company) {
            $this->companyName = $this->company->name;
            $this->website = $this->company->website;
        }
    }

    public static function fromModel(\Src\Domain\Leads\Entities\Lead $lead): self
    {
        return self::from([
            ...$lead->toArray(),
            'company' => $lead->company ? LeadCompanyData::from($lead->company) : null,
            'notes' => $lead->notes ? LeadNoteData::collect($lead->notes) : [],
            'reminders' => $lead->reminders ? LeadReminderData::collect($lead->reminders) : [],
            'files' => $lead->files ? LeadFileData::collect($lead->files) : [],
            'interaction' => $lead->interaction ? LeadInteractionData::from($lead->interaction) : null,
            'assigned_users' => $lead->assignedUsers ? LeadUserData::collect($lead->assignedUsers) : [],
        ]);
    }
}
