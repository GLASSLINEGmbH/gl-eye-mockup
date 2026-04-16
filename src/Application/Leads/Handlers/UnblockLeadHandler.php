<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\UnblockLeadCommand;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class UnblockLeadHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(UnblockLeadCommand $command): void
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Lead not found');
        }

        if (! $lead->is_blocked) {
            return;
        }

        $lead->is_blocked = false;
        $this->leadsRepository->save($lead);

        // Log activity
        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'unblocked',
            'content' => 'Lead unblocked',
        ]);
    }
}
