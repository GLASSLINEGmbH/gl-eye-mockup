<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

class RevertAccidentalSwissMigration extends Command
{
    protected $signature = 'app:revert-accidental-swiss-migration';

    protected $description = 'Revert non-Swiss customers in Swiss workspace using formatted_address';

    public function handle()
    {
        $swissWorkspaceId = 15;
        $germanWorkspaceId = 1;
        $germanyCountryId = 1;

        $this->info('Scanning Swiss workspace for non-Swiss entities (using formatted_address)...');

        // SIMPLE: Revert if formatted_address does NOT contain Switzerland
        $customers = Customer::withoutGlobalScopes()
            ->where('workspace_id', $swissWorkspaceId)
            ->whereHas('addresses', function ($q) {
                $q->where('formatted_address', 'not like', '%Switzerland%')
                    ->where('formatted_address', 'not like', '%Schweiz%');
            })
            ->with(['addresses'])
            ->get();

        $this->info('Found '.$customers->count().' non-Swiss customers to revert.');

        foreach ($customers as $customer) {
            $this->info("Reverting: {$customer->company}");

            DB::transaction(function () use ($customer, $germanWorkspaceId, $germanyCountryId) {
                $customer->update([
                    'workspace_id' => $germanWorkspaceId,
                    'country_id' => $germanyCountryId,
                ]);

                foreach ($customer->addresses as $addr) {
                    $addr->update(['country_id' => $germanyCountryId]);
                }
            });
        }

        // LEADS
        $this->info('Scanning Swiss workspace for non-Swiss leads...');

        $leads = Lead::withoutGlobalScopes()
            ->where('workspace_id', $swissWorkspaceId)
            ->whereHas('company', function ($q) {
                $q->where('formatted_address', 'not like', '%Switzerland%')
                    ->where('formatted_address', 'not like', '%Schweiz%');
            })
            ->with(['company'])
            ->get();

        $this->info('Found '.$leads->count().' non-Swiss leads to revert.');

        foreach ($leads as $lead) {
            $companyName = $lead->company ? $lead->company->name : 'Unknown';
            $this->info("Reverting Lead: {$companyName}");

            DB::transaction(function () use ($lead, $germanWorkspaceId) {
                $lead->update(['workspace_id' => $germanWorkspaceId]);
                if ($lead->company) {
                    $lead->company->update([
                        'country' => 'Germany',
                        'country_code' => 'DE',
                    ]);
                }
            });
        }

        $this->info('Revert completed.');

        return 0;
    }
}
