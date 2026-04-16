<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

class AssignWorkspacesFromAddress extends Command
{
    protected $signature = 'app:assign-workspaces-from-address
                            {--dry-run : Show what would be changed without making changes}';

    protected $description = 'Assign ALL customers/leads to correct workspace using formatted_address country';

    // Country name (from formatted_address, last segment) -> [workspace_id, country_id]
    private array $countryMap = [
        // Germany (default)
        'Germany' => [1, 1],
        'Deutschland' => [1, 1],

        // Austria
        'Austria' => [2, 2],
        'Österreich' => [2, 2],

        // Czech Republic
        'Czechia' => [3, 3],
        'Czech Republic' => [3, 3],
        'Tschechien' => [3, 3],

        // Slovakia
        'Slovakia' => [4, 4],
        'Slowakei' => [4, 4],

        // Italy
        'Italy' => [5, 5],
        'Italien' => [5, 5],

        // Luxembourg
        'Luxembourg' => [6, 6],
        'Luxemburg' => [6, 6],

        // Georgia
        'Georgia' => [7, 7],
        'Georgien' => [7, 7],

        // Serbia
        'Serbia' => [8, 8],
        'Serbien' => [8, 8],

        // Romania
        'Romania' => [9, 9],
        'Rumänien' => [9, 9],

        // France
        'France' => [10, 10],
        'Frankreich' => [10, 10],

        // Bulgaria
        'Bulgaria' => [11, 11],
        'Bulgarien' => [11, 11],

        // Belgium
        'Belgium' => [12, 12],
        'Belgien' => [12, 12],

        // Poland
        'Poland' => [13, 13],
        'Polen' => [13, 13],

        // Russia
        'Russia' => [14, 14],
        'Russland' => [14, 14],

        // Switzerland
        'Switzerland' => [15, 16],
        'Schweiz' => [15, 16],
    ];

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $defaultWorkspaceId = 1; // Germany
        $defaultCountryId = 1;

        if ($dryRun) {
            $this->warn('🔍 DRY RUN — no changes will be made');
        }

        // ---- CUSTOMERS ----
        $this->info('Scanning ALL customers...');

        $stats = ['moved' => 0, 'stayed' => 0, 'no_address' => 0, 'skipped_duplicate' => 0];

        Customer::withoutGlobalScopes()
            ->with(['addresses'])
            ->chunkById(500, function ($customers) use ($dryRun, $defaultWorkspaceId, $defaultCountryId, &$stats) {
                foreach ($customers as $customer) {
                    $mainAddress = $customer->addresses->first();

                    if (! $mainAddress || ! $mainAddress->formatted_address) {
                        $stats['no_address']++;

                        continue;
                    }

                    // Extract country from the LAST segment of formatted_address
                    $countryPart = $this->extractCountry($mainAddress->formatted_address);

                    if (! $countryPart || ! isset($this->countryMap[$countryPart])) {
                        $stats['stayed']++;

                        continue;
                    }

                    [$targetWorkspaceId, $targetCountryId] = $this->countryMap[$countryPart];

                    // Skip if already correct
                    if ($customer->workspace_id === $targetWorkspaceId) {
                        $stats['stayed']++;

                        continue;
                    }

                    // Check for duplicate in target workspace
                    $exists = Customer::withoutGlobalScopes()
                        ->where('workspace_id', $targetWorkspaceId)
                        ->where('company', $customer->company)
                        ->where('id', '!=', $customer->id)
                        ->exists();

                    if ($exists) {
                        // Delete the incorrect duplicate (current one in wrong workspace)
                        // The correct one already exists in the target workspace
                        $this->warn("  ⚠ Deleting wrong-workspace duplicate: {$customer->company} (#{$customer->id}) from workspace {$customer->workspace_id}");

                        if (! $dryRun) {
                            DB::transaction(function () use ($customer) {
                                DB::table('customer_map_data')->where('customer_id', $customer->id)->delete();
                                DB::table('customer_addresses')->where('customer_id', $customer->id)->delete();
                                $customer->delete();
                            });
                        }

                        $stats['skipped_duplicate']++;

                        continue;
                    }

                    $this->line("  → Moving {$customer->company} from workspace {$customer->workspace_id} to {$targetWorkspaceId} ({$countryPart})");

                    if (! $dryRun) {
                        DB::transaction(function () use ($customer, $targetWorkspaceId, $targetCountryId) {
                            $customer->update([
                                'workspace_id' => $targetWorkspaceId,
                                'country_id' => $targetCountryId,
                            ]);

                            foreach ($customer->addresses as $addr) {
                                $addr->update(['country_id' => $targetCountryId]);
                            }
                        });
                    }

                    $stats['moved']++;
                }
            });

        $this->info("Customers — Moved: {$stats['moved']}, Stayed: {$stats['stayed']}, No Address: {$stats['no_address']}, Skipped Duplicate: {$stats['skipped_duplicate']}");

        // ---- LEADS ----
        $this->info('Scanning ALL leads...');

        $leadStats = ['moved' => 0, 'stayed' => 0, 'no_address' => 0];

        Lead::withoutGlobalScopes()
            ->with(['company'])
            ->chunkById(500, function ($leads) use ($dryRun, $defaultWorkspaceId, &$leadStats) {
                foreach ($leads as $lead) {
                    if (! $lead->company || ! $lead->company->formatted_address) {
                        $leadStats['no_address']++;

                        continue;
                    }

                    $countryPart = $this->extractCountry($lead->company->formatted_address);

                    if (! $countryPart || ! isset($this->countryMap[$countryPart])) {
                        $leadStats['stayed']++;

                        continue;
                    }

                    [$targetWorkspaceId] = $this->countryMap[$countryPart];

                    if ($lead->workspace_id === $targetWorkspaceId) {
                        $leadStats['stayed']++;

                        continue;
                    }

                    $this->line("  → Moving Lead {$lead->company->name} from workspace {$lead->workspace_id} to {$targetWorkspaceId} ({$countryPart})");

                    if (! $dryRun) {
                        DB::transaction(function () use ($lead, $targetWorkspaceId) {
                            $lead->update(['workspace_id' => $targetWorkspaceId]);
                        });
                    }

                    $leadStats['moved']++;
                }
            });

        $this->info("Leads — Moved: {$leadStats['moved']}, Stayed: {$leadStats['stayed']}, No Address: {$leadStats['no_address']}");

        $totalMoved = $stats['moved'] + $leadStats['moved'];
        $this->info("✅ Complete. Total moved: {$totalMoved}");

        return 0;
    }

    /**
     * Extract the country name from a formatted_address.
     * Google's formatted_address usually ends with ", Country"
     * but some (e.g. Russia) end with ", Country, PostalCode".
     */
    private function extractCountry(string $formattedAddress): ?string
    {
        $parts = array_map('trim', explode(',', $formattedAddress));

        if (empty($parts)) {
            return null;
        }

        $lastPart = end($parts);

        // If the last segment is purely numeric (postal code), use second-to-last
        if (preg_match('/^\d+$/', $lastPart) && count($parts) >= 2) {
            $lastPart = $parts[count($parts) - 2];
        }

        return $lastPart ?: null;
    }
}
