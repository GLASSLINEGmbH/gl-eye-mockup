<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

class MigrateSwissCustomers extends Command
{
    protected $signature = 'app:migrate-swiss-customers';

    protected $description = 'Migrate Swiss customers using formatted_address country';

    public function handle()
    {
        $germanWorkspaceId = 1;
        $swissWorkspaceId = 15;
        $switzerlandCountryId = 16;

        $this->info('Searching for Swiss Customers in German workspace (using formatted_address)...');

        // SIMPLE: Only migrate if formatted_address says "Switzerland"
        $customers = Customer::withoutGlobalScopes()
            ->where('workspace_id', $germanWorkspaceId)
            ->whereHas('addresses', function ($q) {
                $q->where('formatted_address', 'like', '%Switzerland%')
                    ->orWhere('formatted_address', 'like', '%Schweiz%');
            })
            ->with(['addresses'])
            ->get();

        $this->info('Found '.$customers->count().' Swiss customers to migrate.');

        foreach ($customers as $customer) {
            // Skip duplicates
            $exists = Customer::withoutGlobalScopes()
                ->where('workspace_id', $swissWorkspaceId)
                ->where('company', $customer->company)
                ->where('id', '!=', $customer->id)
                ->exists();

            if ($exists) {
                $this->warn("Skipping duplicate: {$customer->company}");

                continue;
            }

            $this->info("Migrating: {$customer->company}");

            DB::transaction(function () use ($customer, $swissWorkspaceId, $switzerlandCountryId) {
                $customer->update([
                    'workspace_id' => $swissWorkspaceId,
                    'country_id' => $switzerlandCountryId,
                ]);

                foreach ($customer->addresses as $addr) {
                    $addr->update(['country_id' => $switzerlandCountryId]);
                }
            });
        }

        // LEADS
        $this->info('Searching for Swiss Leads in German workspace...');

        $leads = Lead::withoutGlobalScopes()
            ->where('workspace_id', $germanWorkspaceId)
            ->whereHas('company', function ($q) {
                $q->where('formatted_address', 'like', '%Switzerland%')
                    ->orWhere('formatted_address', 'like', '%Schweiz%');
            })
            ->with(['company'])
            ->get();

        $this->info('Found '.$leads->count().' Swiss leads to migrate.');

        foreach ($leads as $lead) {
            $companyName = $lead->company ? $lead->company->name : 'Unknown';
            $this->info("Migrating Lead: {$companyName}");

            DB::transaction(function () use ($lead, $swissWorkspaceId) {
                $lead->update(['workspace_id' => $swissWorkspaceId]);
                if ($lead->company) {
                    $lead->company->update([
                        'country' => 'Switzerland',
                        'country_code' => 'CH',
                    ]);
                }
            });
        }

        $this->info('Swiss migration completed.');

        return 0;
    }
}
