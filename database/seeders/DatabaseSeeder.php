<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Calendar\Seeders\CalendarSeeder;
use Src\Domain\Catalog\Seeders\CatalogSeeder;
use Src\Domain\ContactPartners\Seeders\ContactPartnerDomainSeeder;
use Src\Domain\Country\Seeders\CountryDomainSeeder;
use Src\Domain\Currency\Seeders\CurrencyDomainSeeder;
use Src\Domain\Customers\Seeders\CustomerDomainSeeder;
use Src\Domain\Users\Seeders\UserSeeder;
use Src\Domain\Workspace\Seeders\WorkspaceDomainSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Orchestrates all domain seeders.
     */
    public function run(): void
    {
        $this->command->info('🌱 Seeding database...');
        $this->command->newLine();

        // Seed foundational domains first
        $this->call(CurrencyDomainSeeder::class);
        $this->call(CountryDomainSeeder::class);
        $this->call(\Database\Seeders\ReferenceDataSeeder::class); // Seed term options early
        $this->call(\Database\Seeders\RegionsSeeder::class); // Seed Regions early
        $this->call(WorkspaceDomainSeeder::class);

        // Seed Catalog domain (foundational for products)
        $this->call(CatalogSeeder::class);

        // Seed Pricing domain (relies on Catalog and Workspaces)
        $this->call(\Src\Domain\Pricing\Seeders\PricingSeeder::class);

        // Sort Systems (Custom sorting requirement)
        $this->call(\Src\Domain\Catalog\Seeders\SortSystemsSeeder::class);
        $this->call(\Src\Domain\Catalog\Seeders\SortCategoriesSeeder::class);

        // Seed Authorization domain
        $this->call(AuthorizationSeeder::class);

        // Seed Users domain (requires Authorization and Workspace)
        $this->call(UserSeeder::class);

        // Seed ContactPartners domain (requires Workspace)
        $this->call(ContactPartnerDomainSeeder::class);

        // Seed Customers domain (requires Workspace)
        $this->call(CustomerDomainSeeder::class);

        // Seed Terms Packages (1 per workspace)
        $this->call(\Src\Domain\TermsPackages\Seeders\TermsPackageSeeder::class);

        // Seed Sales Partners (Vertriebspartner) - Must run BEFORE region assignment
        // This creates the postal code ranges needed for region assignment
        $this->call(VertriebspartnerSeeder::class);

        // Assign regions to customers based on postal codes
        $this->command->info('🗺️  Assigning regions to customers...');
        \Illuminate\Support\Facades\Artisan::call('customers:assign-regions');
        $this->command->info('✓ Regions assigned successfully');

        // Seed Maps domain (requires Customers and Leads)
        $this->call(\Src\Domain\Maps\Seeders\MapsDomainSeeder::class);

        // Seed Calendar domain (requires Users, Customers, Leads)
        $this->call(CalendarSeeder::class);

        $this->command->newLine();
        $this->command->info('✅ Database seeding completed successfully!');
    }
}
