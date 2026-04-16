<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\MatchLeadsToCustomersCommand;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

final class MatchLeadsToCustomersHandler
{
    public function handle(MatchLeadsToCustomersCommand $command): array
    {
        $processed = 0;
        $matched = 0;

        Lead::where('workspace_id', $command->workspaceId)
            ->whereNull('matched_customer_id')
            ->with('company')
            ->chunk(100, function ($leads) use (&$processed, &$matched, $command) {
                // Collect identifiers
                $emails = $leads->pluck('contact_email')->filter()->values()->toArray();
                $companyNames = $leads->pluck('company.name')->filter()->values()->toArray();

                if (empty($emails) && empty($companyNames)) {
                    return;
                }

                // Find matching customers
                $customers = Customer::where('workspace_id', $command->workspaceId)
                    ->where(function ($q) use ($emails, $companyNames) {
                        if (! empty($emails)) {
                            $q->orWhereIn('email', $emails);
                        }
                        if (! empty($companyNames)) {
                            $q->orWhereIn('company', $companyNames);
                            // Also match 'name' just in case customer is stored as person
                            $q->orWhereIn('name', $companyNames);
                        }
                    })
                    ->get(['id', 'email', 'company', 'name']);

                foreach ($leads as $lead) {
                    $processed++;
                    $match = null;

                    // 1. Try Email Match
                    if ($lead->contact_email) {
                        $match = $customers->firstWhere('email', $lead->contact_email);
                    }

                    // 2. Try Company Name Match
                    if (! $match && $lead->company && $lead->company->name) {
                        $match = $customers->first(function ($customer) use ($lead) {
                            return
                                strcasecmp((string) $customer->company, $lead->company->name) === 0 ||
                                strcasecmp((string) $customer->name, $lead->company->name) === 0;
                        });
                    }

                    if ($match) {
                        $lead->update([
                            'matched_customer_id' => $match->id,
                        ]);

                        // Also update LeadCompany if needed
                        if ($lead->company) {
                            $lead->company->update([
                                'is_customer' => true,
                                'matched_customer_id' => $match->id,
                            ]);
                        }

                        $matched++;
                    }
                }
            });

        return [
            'processed' => $processed,
            'matched' => $matched,
        ];
    }
}
