<?php

declare(strict_types=1);

namespace Src\Application\Users\Data;

/**
 * DTO for user invite form initial data.
 */
final readonly class UserInviteInitialDataDTO
{
    public function __construct(
        public array $stats,
        public array $availableRoles,
        public array $availablePositions,
        public array $availableWorkspaces,
        public array $availableDepartments,
        public array $availableRegions,
        public array $availableCountries,
        public array $availableLocales,
        public array $expiryOptions,
        public array $defaults,
        public array $invitations,
    ) {}

    public function toArray(): array
    {
        return [
            'stats' => $this->stats,
            'availableRoles' => $this->availableRoles,
            'availablePositions' => $this->availablePositions,
            'availableWorkspaces' => $this->availableWorkspaces,
            'availableDepartments' => $this->availableDepartments,
            'availableRegions' => $this->availableRegions,
            'availableCountries' => $this->availableCountries,
            'availableLocales' => $this->availableLocales,
            'expiryOptions' => $this->expiryOptions,
            'defaults' => $this->defaults,
            'invitations' => $this->invitations,
        ];
    }
}
