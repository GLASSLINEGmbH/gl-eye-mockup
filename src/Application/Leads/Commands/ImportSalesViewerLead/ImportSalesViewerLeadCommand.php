<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands\ImportSalesViewerLead;

/**
 * Command to import a single lead from SalesViewer.
 * This command is called for each session in the SalesViewer API response.
 */
final readonly class ImportSalesViewerLeadCommand
{
    /**
     * @param  array<string, mixed>  $sessionData  Raw session data from SalesViewer API
     * @param  string|null  $batchId  Optional batch ID for tracking imports
     */
    public function __construct(
        private array $sessionData,
        private ?string $batchId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function sessionData(): array
    {
        return $this->sessionData;
    }

    public function batchId(): ?string
    {
        return $this->batchId;
    }
}
