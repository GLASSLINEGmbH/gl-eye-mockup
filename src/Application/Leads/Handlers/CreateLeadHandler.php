<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Support\Facades\DB;
use Src\Application\Leads\Commands\CreateLeadCommand;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Leads\Events\LeadCreated;
use Src\Domain\Leads\Repositories\LeadCompanyRepositoryInterface;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class CreateLeadHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository,
        private LeadCompanyRepositoryInterface $companyRepository
    ) {}

    public function handle(CreateLeadCommand $command): Lead
    {
        return DB::transaction(function () use ($command) {
            // 1. Find or Create Company
            // Simple deduplication by exact name for now, should be improved with fingerprinting later
            $company = LeadCompany::firstOrCreate(
                ['name' => $command->companyName],
                [
                    'website' => $command->website,
                    'street' => $command->street,
                    'city' => $command->city,
                    'zip' => $command->zip,
                    'country' => $command->country,
                    'fingerprint' => md5($command->companyName.($command->city ?? '')), // Simple fingerprint
                ]
            );

            // 2. Create Lead
            $lead = new Lead;
            $lead->workspace_id = $command->workspaceId;
            $lead->company_id = $company->id;
            $lead->contact_name = $command->contactName;
            $lead->contact_email = $command->email;
            $lead->contact_phone = $command->phone;
            $lead->status = $command->status;
            $lead->priority = $command->priority;
            $lead->assigned_to_user_id = $command->assignedToUserId;
            $lead->manually_created = $command->manuallyCreated;

            if ($command->assignedToUserId) {
                $lead->assigned_at = now();
            }

            $this->leadsRepository->save($lead);

            // 3. Add initial note if provided
            if ($command->notes) {
                // Should use AddLeadNoteCommand or repository method, but direct create here for simplicity in transaction
                $lead->notes()->create([
                    'user_id' => auth()->id(), // Assuming auth context, or pass user_id in command
                    'note' => $command->notes,
                ]);
            }

            // 4. Dispatch Event
            LeadCreated::dispatch($lead);

            // 5. Dispatch Geocoding Job
            \Src\Infrastructure\Maps\Jobs\GeocodeLeadAddressJob::dispatch($lead->id);

            return $lead;
        });
    }
}
