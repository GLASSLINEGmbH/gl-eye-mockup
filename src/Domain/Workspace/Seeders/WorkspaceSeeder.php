<?php

declare(strict_types=1);

namespace Src\Domain\Workspace\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Workspace\Entities\Workspace;

class WorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        // Create workspaces ONLY for the specified 14 countries
        $targetCountries = [
            'Deutschland',
            'Österreich',
            'Tschechien',
            'Slowakei',
            'Italien',
            'Luxemburg',
            'Georgien',
            'Serbien',
            'Rumänien',
            'Frankreich',
            'Bulgarien',
            'Belgien',
            'Polen',
            'Russland',
            'Switzerland',
        ];

        $countries = Country::whereIn('name', $targetCountries)->get();
        $targetCountryIds = $countries->pluck('id')->toArray();

        // Identify Deutschland Workspace ID
        $deutschlandCountry = $countries->firstWhere('name', 'Deutschland');
        $deutschlandWorkspace = Workspace::where('country_id', $deutschlandCountry->id)->first();

        if ($deutschlandWorkspace) {
            // Reassign customers from workspaces that are NOT in the target list to Deutschland
            $unauthorizedWorkspaces = Workspace::whereNotIn('country_id', $targetCountryIds)->get();
            $unauthorizedWorkspaceIds = $unauthorizedWorkspaces->pluck('id')->toArray();

            if (! empty($unauthorizedWorkspaceIds)) {
                $reassignedCount = \Src\Domain\Customers\Entities\Customer::withoutGlobalScopes()
                    ->whereIn('workspace_id', $unauthorizedWorkspaceIds)
                    ->update(['workspace_id' => $deutschlandWorkspace->id]);

                if ($reassignedCount > 0) {
                    $this->command->info("→ Customer: Reassigned {$reassignedCount} customers from unauthorized workspaces to Deutschland");
                }
            }
        }

        // Delete workspaces that are NOT in the target list
        $deletedCount = Workspace::whereNotIn('country_id', $targetCountryIds)->delete();
        if ($deletedCount > 0) {
            $this->command->warn("! Workspace: Deleted {$deletedCount} unauthorized workspaces");
        }

        $count = 0;
        foreach ($countries as $country) {
            Workspace::updateOrCreate(
                ['country_id' => $country->id],
                [
                    'name' => $country->name,
                    'slug' => Str::slug($country->name),
                    'description' => "Business operations in {$country->name}",
                    'is_active' => true,
                    'settings' => [],
                    'translations' => $country->translations,
                ]
            );
            $count++;
        }

        $this->command->info("✓ Workspace: Seeded {$count} workspaces");

        // Cache marker colors for all customers and leads
        $this->command->info('🎨 Caching marker colors...');
        \Illuminate\Support\Facades\Artisan::call('maps:cache-colors');
        $this->command->info('✓ Colors cached successfully');
    }
}
