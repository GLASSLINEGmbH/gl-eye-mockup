<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\BlockLeadCommand;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class BlockLeadHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(BlockLeadCommand $command): void
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Lead not found');
        }

        if ($lead->is_blocked) {
            return;
        }

        $lead->is_blocked = true;
        $this->leadsRepository->save($lead);

        // Log activity
        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'blocked',
            'content' => 'Lead blocked',
        ]);
    }
}
