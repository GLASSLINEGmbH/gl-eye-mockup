<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Entities\CustomerAssignment;
use Src\Domain\Customers\Entities\CustomerContactPerson;
use Src\Domain\Customers\Entities\CustomerMetric;
use Src\Domain\Customers\Entities\CustomerPreference;
use Src\Domain\Customers\Entities\CustomerYearlyRevenue;
use Src\Domain\Customers\Enums\ContactMethod;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Customers\Enums\Salutation;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadActivity;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Leads\Entities\LeadInteraction;
use Src\Domain\Leads\Entities\LeadMapData;
use Src\Domain\Leads\Entities\LeadNote;
use Src\Domain\Leads\Entities\LeadReminder;
use Src\Domain\Leads\Entities\LeadSession;
use Src\Domain\Leads\Entities\LeadSource;
use Src\Domain\Leads\Entities\LeadVisit;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Domain\Maps\Entities\CustomerMapData;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\MapShape;
use Src\Domain\Maps\Enums\VisitType;
use Src\Domain\Maps\Services\ColorDeterminationService;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Workspace\Entities\Workspace;

class DemoDataResetSeeder extends Seeder
{
    private const CUSTOMER_COUNT = 1000;

    private const LEAD_COUNT = 250;

    private const OFFER_COUNT = 220;

    private const KEEP_USER_EMAILS = [
        'admin@example.com',
        'super_admin@example.com',
        'adelin.huluban@glassline.de',
    ];

    private Generator $faker;

    private Collection $countries;

    private Collection $workspacesByCountry;

    private Collection $regions;

    private Collection $regionBundles;

    private Collection $roles;

    private Collection $productVariants;

    private Collection $priceListsByWorkspace;

    private Collection $termOptions;

    private ColorDeterminationService $colorService;

    private array $regionCenters = [
        'Nord 1' => [53.5511, 9.9937],
        'Nord 2' => [52.3759, 9.7320],
        'Mitte' => [50.1109, 8.6821],
        'West' => [50.9375, 6.9603],
        'Ost' => [51.3397, 12.3731],
        'Süd-West' => [48.7758, 9.1829],
        'Süd-Ost' => [48.1351, 11.5820],
        'Österreich' => [48.2082, 16.3738],
        'Tschechien' => [50.0755, 14.4378],
        'Slowakei' => [48.1486, 17.1077],
        'Italien' => [45.4642, 9.1900],
        'Luxemburg' => [49.6116, 6.1319],
        'Frankreich' => [48.5734, 7.7521],
        'Rumänien' => [44.4268, 26.1025],
        'Serbien' => [44.7866, 20.4489],
        'Georgien' => [41.7151, 44.8271],
    ];

    public function run(): void
    {
        $this->faker = FakerFactory::create('de_DE');
        $this->colorService = app(ColorDeterminationService::class);
        DB::disableQueryLog();

        $this->command?->info('Resetting business data and seeding a large demo dataset...');

        $this->call(AuthorizationSeeder::class);
        $this->loadReferenceData();
        $this->resetOperationalData();

        $systemUsers = $this->seedSystemUsers();
        $salesTeam = $this->seedSalesTeam($systemUsers);
        $this->seedContactPartners($salesTeam, $systemUsers);

        $customers = $this->seedCustomers($salesTeam);
        $leads = $this->seedLeads($salesTeam, $customers);
        $this->seedOffers($salesTeam, $customers);
        $this->seedVisits($salesTeam, $customers, $leads);

        $this->command?->newLine();
        $this->command?->info('Demo reset completed.');
        $this->command?->table(
            ['Area', 'Count'],
            [
                ['Sales users', $salesTeam->count()],
                ['Customers', $customers->count()],
                ['Leads', $leads->count()],
                ['Offers', Offer::count()],
                ['Visits / protocols', MapVisit::count()],
            ]
        );
    }

    private function loadReferenceData(): void
    {
        $this->countries = Country::query()->where('is_active', true)->get()->keyBy('id');
        $this->workspacesByCountry = Workspace::query()->where('is_active', true)->get()->keyBy('country_id');
        $this->roles = Role::query()->get()->keyBy('name');

        $this->regions = collect(DB::table('regions')
            ->select('id', 'name', 'country_id')
            ->orderBy('name')
            ->get())->keyBy('id');

        $this->regionBundles = collect(DB::table('regions')
            ->leftJoin('postal_codes', 'postal_codes.region_id', '=', 'regions.id')
            ->select(
                'regions.id',
                'regions.name',
                'regions.country_id',
                'postal_codes.start_code',
                'postal_codes.end_code'
            )
            ->orderBy('regions.name')
            ->get())
            ->groupBy('id')
            ->map(function (Collection $rows): array {
                $first = $rows->first();

                return [
                    'id' => (int) $first->id,
                    'name' => (string) $first->name,
                    'country_id' => (int) $first->country_id,
                    'postal_ranges' => $rows
                        ->filter(fn ($row) => $row->start_code !== null && $row->end_code !== null)
                        ->map(fn ($row) => [
                            'start' => (string) $row->start_code,
                            'end' => (string) $row->end_code,
                        ])
                        ->values()
                        ->all(),
                ];
            });

        $this->productVariants = collect(DB::table('product_variants')
            ->leftJoin('products', 'products.id', '=', 'product_variants.product_id')
            ->leftJoin('unit_of_measures', 'unit_of_measures.id', '=', 'product_variants.uom_id')
            ->select(
                'product_variants.id',
                'product_variants.product_id',
                'product_variants.sku',
                'product_variants.name',
                'product_variants.length',
                'products.name as product_name',
                'unit_of_measures.code as uom_code',
                'unit_of_measures.symbol as uom_symbol'
            )
            ->limit(80)
            ->get());

        $this->priceListsByWorkspace = collect(DB::table('price_lists')
            ->select('id', 'workspace_id')
            ->orderBy('id')
            ->get())
            ->groupBy('workspace_id');

        $this->termOptions = collect([
            'payment' => DB::table('payment_term_types')->pluck('id')->values(),
            'delivery' => DB::table('delivery_term_types')->pluck('id')->values(),
            'shipping' => DB::table('shipping_method_types')->pluck('id')->values(),
        ]);

        if ($this->countries->isEmpty() || $this->workspacesByCountry->isEmpty()) {
            throw new \RuntimeException('Countries and workspaces must be seeded before running DemoDataResetSeeder.');
        }

        if ($this->regions->isEmpty()) {
            throw new \RuntimeException('Regions must exist before running DemoDataResetSeeder.');
        }
    }

    private function resetOperationalData(): void
    {
        $tablesToTruncate = [
            'calendar_event_participants',
            'calendar_events',
            'map_visit_participants',
            'map_visits',
            'planned_route_stops',
            'planned_routes',
            'outbox_emails',
            'error_logs',
            'events',
            'offer_items',
            'offers',
            'lead_user',
            'lead_visits',
            'lead_sessions',
            'lead_files',
            'lead_notes',
            'lead_activities',
            'lead_reminders',
            'lead_interactions',
            'lead_map_data',
            'lead_regions',
            'leads',
            'lead_companies',
            'lead_sources',
            'customer_action_pivot',
            'customer_bank_accounts',
            'customer_contact_persons',
            'customer_yearly_revenues',
            'customer_metrics',
            'customer_assignments',
            'customer_preferences',
            'customer_regions',
            'customer_addresses',
            'customer_map_data',
            'customers',
            'contact_partners',
            'invitations',
            'custom_product_attribute_options',
            'custom_products',
            'user_territories',
            'user_workspace',
            'user_preferences',
            'user_roles',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($tablesToTruncate as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        DB::table('users')
            ->whereNotIn('email', self::KEEP_USER_EMAILS)
            ->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function seedSystemUsers(): Collection
    {
        $defaultWorkspace = Workspace::query()->where('is_active', true)->orderBy('id')->firstOrFail();

        $profiles = [
            [
                'email' => 'admin@example.com',
                'name' => 'Admin',
                'last_name' => 'User',
                'position' => 'Administrator',
                'lang' => 'de',
                'roles' => ['Admin'],
            ],
            [
                'email' => 'super_admin@example.com',
                'name' => 'Super',
                'last_name' => 'Admin',
                'position' => 'Super Administrator',
                'lang' => 'en',
                'roles' => ['Super Admin'],
            ],
            [
                'email' => 'adelin.huluban@glassline.de',
                'name' => 'Adelin',
                'last_name' => 'Huluban',
                'position' => 'Super Administrator',
                'lang' => 'de',
                'roles' => ['Super Admin'],
            ],
        ];

        return collect($profiles)->mapWithKeys(function (array $profile) use ($defaultWorkspace): array {
            $user = User::query()->updateOrCreate(
                ['email' => $profile['email']],
                [
                    'name' => $profile['name'],
                    'last_name' => $profile['last_name'],
                    'password' => Hash::make('password'),
                    'lang' => $profile['lang'],
                    'position' => $profile['position'],
                    'status' => \Src\Domain\Users\Enums\UserStatus::Active,
                    'email_verified_at' => now(),
                    'receive_notifications' => true,
                ]
            );

            $this->attachUserRoles($user->id, $profile['roles']);
            $this->attachUserWorkspaces($user->id, Workspace::query()->where('is_active', true)->pluck('id')->all(), $defaultWorkspace->id);

            return [$profile['email'] => $user];
        });
    }

    private function seedSalesTeam(Collection $systemUsers): Collection
    {
        $assignerId = (int) $systemUsers->get('super_admin@example.com')->id;

        $roster = [
            [
                'key' => 'nora-winter',
                'email' => 'nora.winter@demo.glassline.local',
                'name' => 'Nora',
                'last_name' => 'Winter',
                'position' => 'Sales Team Leader North',
                'role' => 'Sales Team Leader',
                'territories' => ['Nord 1', 'Nord 2', 'Ost'],
            ],
            [
                'key' => 'marco-vogt',
                'email' => 'marco.vogt@demo.glassline.local',
                'name' => 'Marco',
                'last_name' => 'Vogt',
                'position' => 'Sales Team Leader South',
                'role' => 'Sales Team Leader',
                'territories' => ['Mitte', 'West', 'Süd-West', 'Süd-Ost'],
            ],
            [
                'key' => 'lena-hansen',
                'email' => 'lena.hansen@demo.glassline.local',
                'name' => 'Lena',
                'last_name' => 'Hansen',
                'position' => 'Sales Representative North I',
                'role' => 'Sales Representative',
                'territories' => ['Nord 1'],
                'leader' => 'nora-winter',
            ],
            [
                'key' => 'jonas-becker',
                'email' => 'jonas.becker@demo.glassline.local',
                'name' => 'Jonas',
                'last_name' => 'Becker',
                'position' => 'Sales Representative North II',
                'role' => 'Sales Representative',
                'territories' => ['Nord 2'],
                'leader' => 'nora-winter',
            ],
            [
                'key' => 'mila-krause',
                'email' => 'mila.krause@demo.glassline.local',
                'name' => 'Mila',
                'last_name' => 'Krause',
                'position' => 'Sales Representative East',
                'role' => 'Sales Representative',
                'territories' => ['Ost'],
                'leader' => 'nora-winter',
            ],
            [
                'key' => 'paul-richter',
                'email' => 'paul.richter@demo.glassline.local',
                'name' => 'Paul',
                'last_name' => 'Richter',
                'position' => 'Sales Representative Central',
                'role' => 'Sales Representative',
                'territories' => ['Mitte'],
                'leader' => 'marco-vogt',
            ],
            [
                'key' => 'sarah-lenz',
                'email' => 'sarah.lenz@demo.glassline.local',
                'name' => 'Sarah',
                'last_name' => 'Lenz',
                'position' => 'Sales Representative West',
                'role' => 'Sales Representative',
                'territories' => ['West'],
                'leader' => 'marco-vogt',
            ],
            [
                'key' => 'felix-roth',
                'email' => 'felix.roth@demo.glassline.local',
                'name' => 'Felix',
                'last_name' => 'Roth',
                'position' => 'Sales Representative South BW',
                'role' => 'Sales Representative',
                'territories' => ['Süd-West'],
                'leader' => 'marco-vogt',
            ],
            [
                'key' => 'lea-schmid',
                'email' => 'lea.schmid@demo.glassline.local',
                'name' => 'Lea',
                'last_name' => 'Schmid',
                'position' => 'Sales Representative South Bavaria',
                'role' => 'Sales Representative',
                'territories' => ['Süd-Ost'],
                'leader' => 'marco-vogt',
            ],
            [
                'key' => 'anna-hofer',
                'email' => 'anna.hofer@demo.glassline.local',
                'name' => 'Anna',
                'last_name' => 'Hofer',
                'position' => 'External Sales Alpine Markets',
                'role' => 'External Sales Representative',
                'territories' => ['Österreich', 'Tschechien', 'Slowakei'],
            ],
            [
                'key' => 'lorenzo-bassi',
                'email' => 'lorenzo.bassi@demo.glassline.local',
                'name' => 'Lorenzo',
                'last_name' => 'Bassi',
                'position' => 'External Sales Italy',
                'role' => 'External Sales Representative',
                'territories' => ['Italien'],
            ],
            [
                'key' => 'claire-martin',
                'email' => 'claire.martin@demo.glassline.local',
                'name' => 'Claire',
                'last_name' => 'Martin',
                'position' => 'External Sales West Europe',
                'role' => 'External Sales Representative',
                'territories' => ['Frankreich', 'Luxemburg', 'Belgien'],
            ],
            [
                'key' => 'daniel-stan',
                'email' => 'daniel.stan@demo.glassline.local',
                'name' => 'Daniel',
                'last_name' => 'Stan',
                'position' => 'External Sales Southeast Europe',
                'role' => 'External Sales Representative',
                'territories' => ['Rumänien', 'Serbien', 'Georgien'],
            ],
            [
                'key' => 'tobias-preis',
                'email' => 'tobias.preis@demo.glassline.local',
                'name' => 'Tobias',
                'last_name' => 'Preis',
                'position' => 'Price Manager',
                'role' => 'Price Manager',
                'territories' => ['Mitte'],
            ],
        ];

        $territoryOwners = collect();

        foreach ($roster as $profile) {
            $territoryIds = collect($profile['territories'])
                ->map(fn (string $territory) => $this->findRegionIdByName($territory))
                ->filter()
                ->values();

            if ($territoryIds->isEmpty()) {
                continue;
            }

            $workspaceIds = $territoryIds
                ->map(fn (int $regionId) => $this->workspaceIdForCountry((int) $this->regions->get($regionId)->country_id))
                ->filter()
                ->unique()
                ->values();

            $activeWorkspaceId = (int) $workspaceIds->first();

            $user = User::query()->create([
                'name' => $profile['name'],
                'last_name' => $profile['last_name'],
                'email' => $profile['email'],
                'password' => Hash::make('password'),
                'lang' => in_array($profile['role'], ['External Sales Representative'], true) ? 'en' : 'de',
                'position' => $profile['position'],
                'status' => \Src\Domain\Users\Enums\UserStatus::Active,
                'phone' => $this->faker->phoneNumber(),
                'mobile' => $this->faker->phoneNumber(),
                'receive_notifications' => true,
                'email_verified_at' => now(),
            ]);

            $this->attachUserRoles($user->id, [$profile['role']]);
            $this->attachUserWorkspaces($user->id, $workspaceIds->all(), $activeWorkspaceId);
            $this->attachUserTerritories($user->id, $territoryIds->all(), $assignerId);

            $territoryOwners->put($profile['key'], [
                'user' => $user,
                'role' => $profile['role'],
                'leader_key' => $profile['leader'] ?? null,
                'territory_ids' => $territoryIds->all(),
                'workspace_ids' => $workspaceIds->all(),
                'active_workspace_id' => $activeWorkspaceId,
                'is_external' => $profile['role'] === 'External Sales Representative',
            ]);
        }

        return $territoryOwners->map(function (array $member) use ($territoryOwners): array {
            $leaderKey = $member['leader_key'];
            $leaderUser = $leaderKey && $territoryOwners->has($leaderKey)
                ? $territoryOwners->get($leaderKey)['user']
                : $member['user'];

            $member['leader_user_id'] = $leaderUser->id;

            return $member;
        });
    }

    private function seedContactPartners(Collection $salesTeam, Collection $systemUsers): void
    {
        $contacts = collect($salesTeam)
            ->map(fn (array $member) => [
                'name' => trim($member['user']->name.' '.$member['user']->last_name),
                'workspace_id' => $member['active_workspace_id'],
                'title' => $member['user']->position,
                'phone' => $member['user']->phone,
                'email' => $member['user']->email,
                'fax' => null,
                'image_path' => null,
                'user_id' => $member['user']->id,
                'created_at' => now(),
                'updated_at' => now(),
            ])
            ->values();

        $supportWorkspaceId = Workspace::query()->where('is_active', true)->value('id');

        $contacts->push([
            'name' => 'Demo Innendienst',
            'workspace_id' => $supportWorkspaceId,
            'title' => 'Inside Sales',
            'phone' => '+49 700 1000 1000',
            'email' => 'inside.sales@demo.glassline.local',
            'fax' => null,
            'image_path' => null,
            'user_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $contacts->push([
            'name' => 'Demo Technischer Support',
            'workspace_id' => $supportWorkspaceId,
            'title' => 'Technical Support',
            'phone' => '+49 700 1000 2000',
            'email' => 'support@demo.glassline.local',
            'fax' => null,
            'image_path' => null,
            'user_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('contact_partners')->insert($contacts->all());
    }

    private function seedCustomers(Collection $salesTeam): Collection
    {
        $progress = $this->command?->getOutput()->createProgressBar(self::CUSTOMER_COUNT);
        $progress?->start();

        $customers = collect();

        for ($i = 0; $i < self::CUSTOMER_COUNT; $i++) {
            $owner = $this->pickSalesOwnerForCustomer($salesTeam, $i);
            $geo = $this->pickGeography($owner['territory_ids']);
            $workspaceId = $this->workspaceIdForCountry($geo['country_id']);
            $country = $this->countries->get($geo['country_id']);
            $contactName = $this->faker->name();
            $companyName = $this->makeCompanyName($i);
            $revenueProfile = $this->customerRevenueProfile($i);

            $customer = Customer::query()->create([
                'workspace_id' => $workspaceId,
                'customer_type_id' => $this->randomIdFrom('customer_types'),
                'industry_id' => $this->randomIdFrom('industries'),
                'country_id' => $geo['country_id'],
                'payment_term_type_id' => $this->randomTermId('payment'),
                'delivery_term_type_id' => $this->randomTermId('delivery'),
                'shipping_method_type_id' => $this->randomTermId('shipping'),
                'email' => Str::slug($companyName).'.'.($i + 1).'@demo-customer.local',
                'name' => $contactName,
                'company' => $companyName,
                'salutation' => $this->randomSalutation(),
                'phone' => $this->faker->phoneNumber(),
                'mobile' => $this->faker->phoneNumber(),
                'fax' => $this->faker->optional(0.3)->phoneNumber(),
                'website' => 'https://'.Str::slug($companyName).'.example',
                'tax_number' => strtoupper($country->code).'-'.$this->faker->numerify('########'),
                'vat_number' => strtoupper($country->code).$this->faker->numerify('########'),
                'vat_id_number' => strtoupper($country->code).$this->faker->numerify('########'),
                'message' => $this->faker->optional(0.35)->sentence(),
                'status' => $this->randomCustomerStatus($i),
                'discounts' => $this->randomDiscountStack(),
            ]);

            CustomerAddress::query()->create([
                'customer_id' => $customer->id,
                'address_type' => \Src\Domain\Customers\Enums\AddressType::Both,
                'street' => $this->faker->streetAddress(),
                'city' => $this->faker->city(),
                'state' => $this->faker->optional(0.2)->state(),
                'postal_code' => $geo['postal_code'],
                'country_id' => $geo['country_id'],
                'region_id' => $geo['region_id'],
                'is_default' => true,
                'formatted_address' => null,
                'place_id' => null,
            ]);

            CustomerPreference::query()->create([
                'customer_id' => $customer->id,
                'preferred_contact_method' => $this->faker->randomElement(ContactMethod::cases()),
            ]);

            CustomerAssignment::query()->create([
                'customer_id' => $customer->id,
                'assigned_user_id' => $owner['user']->id,
                'representative_id' => $owner['leader_user_id'],
                'created_by_user_id' => $owner['leader_user_id'],
                'customer_since' => now()->subDays(rand(30, 1200))->toDateString(),
                'last_contact_at' => now()->subDays(rand(1, 120)),
            ]);

            CustomerMetric::query()->create([
                'customer_id' => $customer->id,
                'total_orders' => $revenueProfile['total_orders'],
                'total_value' => $revenueProfile['total_value'],
                'credit_limit' => rand(40_000, 500_000),
                'last_order_date' => $revenueProfile['last_order_date'],
            ]);

            CustomerMapData::query()->create([
                'customer_id' => $customer->id,
                'latitude' => $geo['latitude'],
                'longitude' => $geo['longitude'],
                'map_visited' => false,
                'map_last_visited_at' => null,
                'map_shape' => MapShape::Circle->value,
                'map_notes' => $this->faker->optional(0.2)->sentence(),
                'cached_colors' => $this->colorService->determineColors(
                    $revenueProfile['total_orders'],
                    $revenueProfile['revenues'],
                    false
                ),
                'location_type' => 'demo_seed',
                'viewport' => $this->makeViewport($geo['latitude'], $geo['longitude']),
                'partial_match' => false,
            ]);

            foreach (range(1, rand(1, 3)) as $contactIndex) {
                CustomerContactPerson::query()->create([
                    'customer_id' => $customer->id,
                    'salutation' => $this->randomSalutation(),
                    'first_name' => $this->faker->firstName(),
                    'last_name' => $this->faker->lastName(),
                    'department' => $this->faker->randomElement(['Einkauf', 'Projektleitung', 'Technik', 'Geschäftsführung']),
                    'function' => $this->faker->jobTitle(),
                    'phone' => $this->faker->phoneNumber(),
                    'fax' => null,
                    'mobile' => $this->faker->phoneNumber(),
                    'email' => Str::slug($companyName).'.kontakt'.$contactIndex.'@demo-customer.local',
                    'email_private' => null,
                    'homepage' => null,
                    'phone_private' => null,
                    'fax_private' => null,
                    'is_main_contact' => $contactIndex === 1,
                    'crm_sync' => true,
                    'sort_order' => $contactIndex,
                ]);
            }

            foreach ($revenueProfile['revenues'] as $year => $revenue) {
                CustomerYearlyRevenue::query()->create([
                    'customer_id' => $customer->id,
                    'year' => $year,
                    'revenue' => $revenue,
                    'offer_volume' => (int) round($revenue * $this->faker->randomFloat(2, 1.08, 1.65)),
                    'currency_code' => 'EUR',
                ]);
            }

            $customers->push([
                'customer' => $customer,
                'region_id' => $geo['region_id'],
                'workspace_id' => $workspaceId,
                'country_id' => $geo['country_id'],
                'assigned_user_id' => $owner['user']->id,
                'representative_user_id' => $owner['leader_user_id'],
                'is_external' => $owner['is_external'],
                'latitude' => $geo['latitude'],
                'longitude' => $geo['longitude'],
                'revenue_profile' => $revenueProfile['profile'],
            ]);

            $progress?->advance();
        }

        $progress?->finish();
        $this->command?->newLine(2);

        return $customers;
    }

    private function seedLeads(Collection $salesTeam, Collection $customers): Collection
    {
        $sources = $this->seedLeadSources();
        $customersByRegion = $customers->groupBy('region_id');
        $progress = $this->command?->getOutput()->createProgressBar(self::LEAD_COUNT);
        $progress?->start();

        $leads = collect();

        for ($i = 0; $i < self::LEAD_COUNT; $i++) {
            $owner = $this->pickSalesOwnerForLead($salesTeam, $i);
            $geo = $this->pickGeography($owner['territory_ids']);
            $workspaceId = $this->workspaceIdForCountry($geo['country_id']);
            $companyName = $this->makeLeadCompanyName($i);
            $status = $this->randomLeadStatus($i);
            $matchedCustomer = $this->pickMatchedCustomerForLead(
                $customersByRegion->get($geo['region_id'], collect()),
                $status
            );

            $company = LeadCompany::query()->create([
                'fingerprint' => (string) Str::uuid(),
                'name' => $companyName,
                'street' => $this->faker->streetAddress(),
                'city' => $this->faker->city(),
                'zip' => $geo['postal_code'],
                'state' => $this->faker->optional(0.15)->state(),
                'state_code' => null,
                'country' => (string) $this->countries->get($geo['country_id'])->name,
                'country_code' => (string) $this->countries->get($geo['country_id'])->code,
                'country_code3' => null,
                'region_id' => $geo['region_id'],
                'phone_code' => null,
                'phone' => $this->faker->phoneNumber(),
                'email' => 'info@'.Str::slug($companyName).'.example',
                'website' => 'https://'.Str::slug($companyName).'.example',
                'sector' => $this->faker->randomElement(['Architektur', 'Metallbau', 'Fassade', 'Generalunternehmer', 'Glasbau']),
                'intro' => $this->faker->optional(0.6)->sentence(),
                'description' => $this->faker->optional(0.35)->paragraph(),
                'xing_url' => null,
                'linkedin_url' => null,
                'card_url' => null,
                'is_customer' => $matchedCustomer !== null,
                'is_favorite' => $this->faker->boolean(10),
                'is_competitor' => $this->faker->boolean(8),
                'matched_customer_id' => $matchedCustomer['customer']->id ?? null,
                'notes' => $this->faker->optional(0.4)->sentence(),
                'place_id' => null,
                'formatted_address' => null,
            ]);

            $assignedAt = now()->subDays(rand(1, 60));
            $lead = Lead::query()->create([
                'workspace_id' => $workspaceId,
                'lead_source_id' => $sources->random()->id,
                'company_id' => $company->id,
                'contact_name' => $this->faker->name(),
                'contact_email' => Str::slug($companyName).'.lead'.$i.'@demo-lead.local',
                'contact_phone' => $this->faker->phoneNumber(),
                'status' => $status,
                'priority' => $this->faker->randomElement(LeadPriority::cases()),
                'is_blocked' => $status === LeadStatus::NO_INTEREST && $this->faker->boolean(35),
                'block_reason' => $status === LeadStatus::NO_INTEREST ? $this->faker->optional(0.6)->sentence() : null,
                'assigned_to_user_id' => $owner['user']->id,
                'assigned_at' => $assignedAt,
                'first_contacted_at' => $assignedAt->copy()->addDays(rand(0, 7)),
                'is_converted' => $status === LeadStatus::CONVERTED,
                'manually_created' => true,
                'imported_at' => null,
                'plz_data' => ['zip' => $geo['postal_code']],
                'matched_customer_id' => $matchedCustomer['customer']->id ?? null,
            ]);

            DB::table('lead_user')->insert([
                'lead_id' => $lead->id,
                'user_id' => $owner['user']->id,
                'assigned_by' => $owner['leader_user_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($owner['leader_user_id'] !== $owner['user']->id) {
                DB::table('lead_user')->insert([
                    'lead_id' => $lead->id,
                    'user_id' => $owner['leader_user_id'],
                    'assigned_by' => $owner['leader_user_id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            LeadMapData::query()->create([
                'lead_id' => $lead->id,
                'latitude' => $geo['latitude'],
                'longitude' => $geo['longitude'],
                'visited' => false,
                'last_visited_at' => null,
                'shape' => MapShape::Circle->value,
                'shape_changed_at' => null,
                'notes' => $this->faker->optional(0.25)->sentence(),
                'cached_colors' => $this->colorService->determineLeadColor(),
                'location_type' => 'demo_seed',
                'viewport' => $this->makeViewport($geo['latitude'], $geo['longitude']),
                'partial_match' => false,
            ]);

            if ($matchedCustomer !== null) {
                $customer = Customer::query()->find($matchedCustomer['customer']->id);
                if ($customer !== null && $customer->lead_id === null) {
                    $customer->update(['lead_id' => $lead->id]);
                    $this->refreshCustomerMapColors($customer->id);
                }
            }

            $wasCalled = $this->faker->boolean(55);
            $wasEmailed = $this->faker->boolean(65);

            LeadInteraction::query()->create([
                'lead_id' => $lead->id,
                'called' => $wasCalled,
                'emailed' => $wasEmailed,
                'last_called_at' => $wasCalled ? now()->subDays(rand(1, 40)) : null,
                'last_emailed_at' => $wasEmailed ? now()->subDays(rand(1, 30)) : null,
            ]);

            foreach (range(1, rand(1, 3)) as $noteIndex) {
                LeadNote::query()->create([
                    'lead_id' => $lead->id,
                    'user_id' => $owner['user']->id,
                    'note' => $this->faker->sentence(rand(8, 16)),
                ]);
            }

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'user_id' => $owner['user']->id,
                'type' => 'assignment',
                'activity_type' => 'demo_seed',
                'old_value' => null,
                'new_value' => (string) $owner['user']->id,
                'content' => 'Lead assigned during demo reset seeding.',
                'metadata' => ['region_id' => $geo['region_id']],
            ]);

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'user_id' => $owner['user']->id,
                'type' => 'status_change',
                'activity_type' => 'demo_seed',
                'old_value' => LeadStatus::NEW->value,
                'new_value' => $status->value,
                'content' => 'Lead status set during demo reset seeding.',
                'metadata' => [],
            ]);

            if ($this->faker->boolean(45)) {
                LeadReminder::query()->create([
                    'lead_id' => $lead->id,
                    'user_id' => $owner['user']->id,
                    'title' => $this->faker->randomElement(['Nachfassen', 'Demo-Termin', 'Angebot vorstellen', 'Unterlagen senden']),
                    'note' => $this->faker->sentence(),
                    'remind_at' => now()->addDays(rand(1, 21)),
                    'notify_before_minutes' => $this->faker->randomElement([15, 30, 60, 120]),
                    'is_completed' => false,
                ]);
            }

            foreach (range(1, rand(1, 2)) as $sessionIndex) {
                $startedAt = now()->subDays(rand(1, 45))->subMinutes(rand(0, 600));
                $duration = rand(60, 1500);

                $session = LeadSession::query()->create([
                    'lead_id' => $lead->id,
                    'session_guid' => (string) Str::uuid(),
                    'started_at' => $startedAt,
                    'last_activity_at' => $startedAt->copy()->addSeconds($duration),
                    'duration_seconds' => $duration,
                    'language' => $this->faker->randomElement(['de', 'en']),
                    'video_url' => null,
                    'referer_url' => $this->faker->randomElement([
                        'https://www.google.com/',
                        'https://www.linkedin.com/',
                        'https://newsletter.example/',
                    ]),
                    'referer_medium' => $this->faker->randomElement(['organic', 'email', 'social']),
                    'referer_source' => $this->faker->randomElement(['google', 'linkedin', 'newsletter']),
                    'referer_term' => null,
                    'campaign' => $this->faker->boolean(25),
                    'offline_campaign' => $this->faker->boolean(10),
                    'clicks' => rand(1, 12),
                    'raw_data' => ['seeded' => true],
                ]);

                foreach (range(1, rand(1, 4)) as $visitIndex) {
                    $visitStarted = $startedAt->copy()->addMinutes(rand(0, 40));

                    LeadVisit::query()->create([
                        'session_id' => $session->id,
                        'url' => $this->faker->randomElement([
                            '/produkte',
                            '/referenzen',
                            '/systeme',
                            '/kontakt',
                            '/downloads',
                        ]),
                        'page_title' => $this->faker->randomElement([
                            'Produktuebersicht',
                            'Referenzprojekte',
                            'Systemdetails',
                            'Kontakt',
                            'Downloads',
                        ]),
                        'started_at' => $visitStarted,
                        'ended_at' => $visitStarted->copy()->addSeconds(rand(20, 240)),
                        'duration_seconds' => rand(20, 240),
                    ]);
                }
            }

            $leads->push([
                'lead' => $lead,
                'region_id' => $geo['region_id'],
                'assigned_user_id' => $owner['user']->id,
                'leader_user_id' => $owner['leader_user_id'],
                'is_external' => $owner['is_external'],
            ]);

            $progress?->advance();
        }

        $progress?->finish();
        $this->command?->newLine(2);

        return $leads;
    }

    private function seedOffers(Collection $salesTeam, Collection $customers): void
    {
        $customerPool = $customers->shuffle()->take(self::OFFER_COUNT);
        $progress = $this->command?->getOutput()->createProgressBar($customerPool->count());
        $progress?->start();

        $year = now()->year;
        $sequence = 1;

        foreach ($customerPool as $entry) {
            $customer = $entry['customer'];
            $status = $this->faker->boolean(72) ? OfferStatus::Sent : OfferStatus::Draft;
            $salesStage = $this->faker->randomElement(OfferSalesStage::cases());
            $userId = $entry['assigned_user_id'];
            $workspaceId = $entry['workspace_id'];
            $countryId = $entry['country_id'];
            $currencyId = (int) $this->countries->get($countryId)->currency_id;
            $priceListId = optional($this->priceListsByWorkspace->get($workspaceId))->random()->id ?? null;
            $itemCount = rand(1, 4);

            $offer = Offer::query()->create([
                'offer_no' => sprintf('DEMO-%s-%05d', $year, $sequence++),
                'workspace_id' => $workspaceId,
                'country_id' => $countryId,
                'currency_id' => $currencyId,
                'customer_id' => $customer->id,
                'user_id' => $userId,
                'price_list_id' => $priceListId,
                'title' => $this->faker->randomElement([
                    'Projektangebot Glasgeländer',
                    'Budgetangebot Fassadensystem',
                    'Angebot Treppenanlage',
                    'Angebot Objektbau',
                ]),
                'status' => $status,
                'sales_stage' => $salesStage,
                'vat_rate' => 19.0,
                'global_discount' => $this->faker->randomElement([0, 0, 2.5, 5, 7.5]),
                'subtotal' => 0,
                'vat' => 0,
                'total' => 0,
                'delivery_cost' => $this->faker->randomElement([0, 0, 95, 180, 320]),
                'packaging_cost' => $this->faker->randomElement([0, 0, 40, 85]),
                'current_step' => $status === OfferStatus::Sent ? 5 : rand(1, 4),
                'valid_until' => now()->addDays(rand(14, 60)),
                'notes' => $this->faker->optional(0.4)->sentence(),
                'payment_term_type_id' => $customer->payment_term_type_id,
                'delivery_term_type_id' => $customer->delivery_term_type_id,
                'shipping_method_type_id' => $customer->shipping_method_type_id,
                'contact_partner_ids' => [],
                'system_configuration' => ['seeded' => true],
                'pdf_preview_confirmed_at' => $status === OfferStatus::Sent ? now()->subDays(rand(1, 45)) : null,
                'confirmed_by' => $status === OfferStatus::Sent ? $userId : null,
                'viewed_at' => $status === OfferStatus::Sent && $this->faker->boolean(65) ? now()->subDays(rand(0, 25)) : null,
                'view_count' => $status === OfferStatus::Sent ? rand(0, 8) : 0,
            ]);

            for ($line = 1; $line <= $itemCount; $line++) {
                $variant = $this->productVariants->isNotEmpty() ? $this->productVariants->random() : null;
                $quantity = rand(2, 40);
                $unitPrice = $this->faker->randomFloat(2, 85, 1800);
                $discount = $this->faker->randomElement([0, 0, 5, 7.5, 10, 12.5]);
                $baseTotal = round($unitPrice * $quantity, 2);
                $discountValue = round($baseTotal * ($discount / 100), 2);
                $lineTotal = round($baseTotal - $discountValue, 2);
                $name = $variant?->name
                    ?? $variant?->product_name
                    ?? $this->faker->randomElement([
                        'Geländersystem Premium',
                        'Tragprofil Objekt',
                        'Pfostenloses Glaselement',
                        'Projektbezogenes Zubehörpaket',
                    ]);

                OfferItem::query()->create([
                    'offer_id' => $offer->id,
                    'item_id' => (string) Str::uuid(),
                    'product_id' => $variant?->product_id,
                    'product_variant_id' => $variant?->id,
                    'custom_product_id' => null,
                    'name' => $name,
                    'quantity' => $quantity,
                    'uom' => $variant?->uom_symbol ?: $variant?->uom_code ?: 'Stk',
                    'unit_price' => $unitPrice,
                    'discount' => $discount,
                    'delivery_length' => $variant?->length,
                    'variant_attributes' => [],
                    'price_net' => round($lineTotal / max(1, $quantity), 4),
                    'discount_value' => $discountValue,
                    'price_total_net' => $lineTotal,
                ]);
            }

            $offer->refresh();
            $offer->calculateTotals();
            $offer->save();

            $progress?->advance();
        }

        $progress?->finish();
        $this->command?->newLine(2);
    }

    private function seedVisits(Collection $salesTeam, Collection $customers, Collection $leads): void
    {
        $customerSample = $customers->shuffle()->take(680);
        $leadSample = $leads->shuffle()->take(120);
        $progress = $this->command?->getOutput()->createProgressBar($customerSample->count() + $leadSample->count());
        $progress?->start();

        foreach ($customerSample as $entry) {
            $visitCount = rand(1, 3);

            foreach (range(1, $visitCount) as $visitIndex) {
                $visitedAt = now()->subDays(rand(1, 420))->subMinutes(rand(0, 600));

                $visit = MapVisit::query()->create([
                    'user_id' => $entry['assigned_user_id'],
                    'visitable_type' => Customer::class,
                    'visitable_id' => $entry['customer']->id,
                    'visited_at' => $visitedAt,
                    'visited_until' => $visitedAt->copy()->addMinutes(rand(20, 150)),
                    'protocol' => $this->faker->paragraph(rand(2, 4)),
                    'external_participants' => $this->faker->optional(0.35)->name(),
                    'industry_id' => $entry['customer']->industry_id,
                    'box_given' => $this->faker->boolean(28),
                    'box_types' => $this->faker->boolean(28)
                        ? $this->faker->randomElements(['sample', 'catalog', 'marketing', 'product'], rand(1, 2))
                        : [],
                    'visit_type' => $this->faker->randomElement(VisitType::cases()),
                    'is_external' => $entry['is_external'],
                ]);

                if ($entry['representative_user_id'] !== $entry['assigned_user_id'] && $this->faker->boolean(45)) {
                    DB::table('map_visit_participants')->insert([
                        'map_visit_id' => $visit->id,
                        'user_id' => $entry['representative_user_id'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $progress?->advance();
        }

        foreach ($leadSample as $entry) {
            $visitedAt = now()->subDays(rand(1, 180))->subMinutes(rand(0, 480));

            $visit = MapVisit::query()->create([
                'user_id' => $entry['assigned_user_id'],
                'visitable_type' => Lead::class,
                'visitable_id' => $entry['lead']->id,
                'visited_at' => $visitedAt,
                'visited_until' => $visitedAt->copy()->addMinutes(rand(15, 120)),
                'protocol' => $this->faker->paragraph(rand(2, 3)),
                'external_participants' => $this->faker->optional(0.4)->name(),
                'industry_id' => null,
                'box_given' => $this->faker->boolean(15),
                'box_types' => $this->faker->boolean(15)
                    ? $this->faker->randomElements(['sample', 'catalog', 'marketing'], rand(1, 2))
                    : [],
                'visit_type' => $this->faker->randomElement(VisitType::cases()),
                'is_external' => $entry['is_external'],
            ]);

            if ($entry['leader_user_id'] !== $entry['assigned_user_id'] && $this->faker->boolean(25)) {
                DB::table('map_visit_participants')->insert([
                    'map_visit_id' => $visit->id,
                    'user_id' => $entry['leader_user_id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $progress?->advance();
        }

        $progress?->finish();
        $this->command?->newLine(2);
    }

    private function seedLeadSources(): Collection
    {
        $sources = collect([
            ['name' => 'Website Contact Form', 'identifier' => 'website'],
            ['name' => 'Trade Fair', 'identifier' => 'trade_fair'],
            ['name' => 'LinkedIn Outreach', 'identifier' => 'linkedin'],
            ['name' => 'Recommendation', 'identifier' => 'referral'],
            ['name' => 'SalesViewer Import', 'identifier' => 'salesviewer'],
        ])->map(fn (array $source) => LeadSource::query()->create($source));

        return $sources;
    }

    private function attachUserRoles(int $userId, array $roleNames): void
    {
        foreach ($roleNames as $roleName) {
            $roleId = $this->roles->get($roleName)?->id;

            if (! $roleId) {
                continue;
            }

            DB::table('user_roles')->insert([
                'user_id' => $userId,
                'role_id' => $roleId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function attachUserWorkspaces(int $userId, array $workspaceIds, int $activeWorkspaceId): void
    {
        foreach (array_unique($workspaceIds) as $workspaceId) {
            DB::table('user_workspace')->insert([
                'user_id' => $userId,
                'workspace_id' => $workspaceId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('user_preferences')->insert([
            'user_id' => $userId,
            'active_workspace_id' => $activeWorkspaceId,
            'preferences' => json_encode(['seeded' => true], JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function attachUserTerritories(int $userId, array $territoryIds, int $assignerId): void
    {
        foreach (array_unique($territoryIds) as $territoryId) {
            DB::table('user_territories')->insert([
                'user_id' => $userId,
                'region_id' => $territoryId,
                'assigned_by' => $assignerId,
                'assigned_at' => now(),
            ]);
        }
    }

    private function pickSalesOwnerForCustomer(Collection $salesTeam, int $offset): array
    {
        $eligible = $salesTeam
            ->filter(fn (array $member) => in_array($member['role'], ['Sales Representative', 'External Sales Representative'], true))
            ->values();

        return $eligible[$offset % $eligible->count()];
    }

    private function pickSalesOwnerForLead(Collection $salesTeam, int $offset): array
    {
        $eligible = $salesTeam
            ->filter(fn (array $member) => in_array($member['role'], ['Sales Representative', 'External Sales Representative'], true))
            ->shuffle()
            ->values();

        return $eligible[$offset % $eligible->count()];
    }

    private function pickGeography(array $territoryIds): array
    {
        $regionId = (int) collect($territoryIds)->random();
        $bundle = $this->regionBundles->get($regionId);
        $postalCode = $this->randomPostalCode($bundle['postal_ranges'], $bundle['country_id']);
        [$latitude, $longitude] = $this->coordinateForRegion($bundle['name']);

        return [
            'region_id' => $regionId,
            'country_id' => $bundle['country_id'],
            'postal_code' => $postalCode,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }

    private function coordinateForRegion(string $regionName): array
    {
        [$baseLat, $baseLng] = $this->regionCenters[$regionName] ?? [50.9375, 8.6821];

        return [
            round($baseLat + $this->faker->randomFloat(6, -0.45, 0.45), 8),
            round($baseLng + $this->faker->randomFloat(6, -0.65, 0.65), 8),
        ];
    }

    private function makeViewport(float $latitude, float $longitude): array
    {
        return [
            'north' => round($latitude + 0.08, 8),
            'south' => round($latitude - 0.08, 8),
            'east' => round($longitude + 0.08, 8),
            'west' => round($longitude - 0.08, 8),
        ];
    }

    private function randomPostalCode(array $ranges, int $countryId): string
    {
        if ($ranges !== []) {
            $range = collect($ranges)->random();
            $start = (int) $range['start'];
            $end = (int) $range['end'];
            $number = rand($start, $end);

            return str_pad((string) $number, strlen((string) $range['start']), '0', STR_PAD_LEFT);
        }

        $countryCode = strtoupper((string) ($this->countries->get($countryId)->code ?? 'DE'));

        return match ($countryCode) {
            'AT' => (string) rand(1000, 9999),
            'CZ', 'SK' => (string) rand(100, 999).' '.rand(10, 99),
            'IT', 'RO', 'RS' => str_pad((string) rand(1000, 99999), 5, '0', STR_PAD_LEFT),
            'GE' => str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT),
            default => str_pad((string) rand(10000, 99999), 5, '0', STR_PAD_LEFT),
        };
    }

    private function randomIdFrom(string $table): ?int
    {
        if (! Schema::hasTable($table)) {
            return null;
        }

        return DB::table($table)->inRandomOrder()->value('id');
    }

    private function randomTermId(string $type): ?int
    {
        $values = $this->termOptions->get($type, collect());

        return $values->isNotEmpty() ? (int) $values->random() : null;
    }

    private function randomSalutation(): Salutation
    {
        return $this->faker->randomElement(Salutation::cases());
    }

    private function customerRevenueProfile(int $index): array
    {
        $currentYear = (int) now()->year;
        $profile = match ($index % 20) {
            0, 1, 2, 3, 4, 5, 6 => 'current_active',
            7, 8, 9, 10 => 'recent_lapsed',
            11, 12, 13 => 'historical',
            14, 15 => 'inquiry_only',
            16, 17 => 'current_with_history',
            default => 'recent_with_history',
        };

        $revenues = match ($profile) {
            'current_active' => [
                $currentYear => rand(35_000, 220_000),
            ],
            'recent_lapsed' => [
                $currentYear - 1 => rand(28_000, 160_000),
                $currentYear - 2 => rand(12_000, 90_000),
            ],
            'historical' => [
                $currentYear - 3 => rand(18_000, 110_000),
                $currentYear - 4 => rand(10_000, 70_000),
            ],
            'current_with_history' => [
                $currentYear => rand(45_000, 240_000),
                $currentYear - 3 => rand(12_000, 80_000),
                $currentYear - 5 => rand(8_000, 45_000),
            ],
            'recent_with_history' => [
                $currentYear - 1 => rand(26_000, 150_000),
                $currentYear - 2 => rand(14_000, 85_000),
                $currentYear - 4 => rand(10_000, 60_000),
            ],
            default => [],
        };

        $totalOrders = match ($profile) {
            'current_active', 'current_with_history' => rand(4, 18),
            'recent_lapsed', 'recent_with_history' => rand(2, 11),
            'historical' => rand(1, 7),
            default => 0,
        };

        $totalValue = array_sum($revenues);

        return [
            'profile' => $profile,
            'revenues' => $revenues,
            'total_orders' => $totalOrders,
            'total_value' => $totalValue,
            'last_order_date' => $totalOrders > 0
                ? now()->subDays(rand(10, 900))->toDateString()
                : null,
        ];
    }

    private function pickMatchedCustomerForLead(Collection $customersInRegion, LeadStatus $status): ?array
    {
        if ($customersInRegion->isEmpty()) {
            return null;
        }

        $eligible = $customersInRegion
            ->filter(fn (array $customer) => ! in_array($customer['revenue_profile'], ['inquiry_only'], true))
            ->values();

        if ($eligible->isEmpty()) {
            return null;
        }

        $shouldMatch = match ($status) {
            LeadStatus::CONVERTED => true,
            LeadStatus::INTERESTED => $this->faker->boolean(35),
            LeadStatus::IN_PROGRESS => $this->faker->boolean(22),
            LeadStatus::NEW => $this->faker->boolean(8),
            LeadStatus::NO_INTEREST => $this->faker->boolean(5),
        };

        return $shouldMatch ? $eligible->random() : null;
    }

    private function refreshCustomerMapColors(int $customerId): void
    {
        $customer = Customer::query()
            ->with(['yearlyRevenues:id,customer_id,year,revenue', 'metrics:id,customer_id,total_orders'])
            ->find($customerId);

        if ($customer === null) {
            return;
        }

        $revenuesByYear = $customer->yearlyRevenues
            ->mapWithKeys(fn (CustomerYearlyRevenue $revenue) => [(int) $revenue->year => (float) $revenue->revenue])
            ->all();

        CustomerMapData::query()
            ->where('customer_id', $customerId)
            ->update([
                'cached_colors' => $this->colorService->determineColors(
                    (int) optional($customer->metrics)->total_orders,
                    $revenuesByYear,
                    $customer->lead_id !== null
                ),
            ]);
    }

    private function randomCustomerStatus(int $index): CustomerStatus
    {
        if ($index % 20 === 0) {
            return CustomerStatus::Archived;
        }

        if ($index % 9 === 0) {
            return CustomerStatus::Inactive;
        }

        return CustomerStatus::Active;
    }

    private function randomLeadStatus(int $index): LeadStatus
    {
        return match (true) {
            $index % 11 === 0 => LeadStatus::CONVERTED,
            $index % 7 === 0 => LeadStatus::NO_INTEREST,
            $index % 3 === 0 => LeadStatus::INTERESTED,
            $index % 2 === 0 => LeadStatus::IN_PROGRESS,
            default => LeadStatus::NEW,
        };
    }

    private function randomDiscountStack(): array
    {
        return $this->faker->boolean(35)
            ? $this->faker->randomElements([2.5, 5, 7.5, 10, 12.5], rand(1, 2))
            : [];
    }

    private function workspaceIdForCountry(int $countryId): int
    {
        return (int) ($this->workspacesByCountry->get($countryId)->id ?? $this->workspacesByCountry->first()->id);
    }

    private function findRegionIdByName(string $name): ?int
    {
        $match = $this->regions->first(fn ($region) => $region->name === $name);

        return $match ? (int) $match->id : null;
    }

    private function makeCompanyName(int $index): string
    {
        $prefix = $this->faker->unique()->company();
        $suffix = collect(['Architektur', 'Metallbau', 'Objektbau', 'Glastechnik', 'Fassadenbau'])->random();

        return sprintf('%s %s %04d', $prefix, $suffix, $index + 1);
    }

    private function makeLeadCompanyName(int $index): string
    {
        $prefix = $this->faker->unique()->company();
        $suffix = collect(['Projektentwicklung', 'Bautraeger', 'Ingenieure', 'Planung', 'Montage'])->random();

        return sprintf('%s %s %03d', $prefix, $suffix, $index + 1);
    }
}
