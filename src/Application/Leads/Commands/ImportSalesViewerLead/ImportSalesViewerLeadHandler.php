<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands\ImportSalesViewerLead;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Leads\Entities\LeadSession;
use Src\Domain\Leads\Entities\LeadSource;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Domain\Leads\Policies\LeadAssignmentPolicy;
use Src\Domain\Leads\Services\CompanyFingerprintService;
use Src\Domain\Leads\Services\LeadPriorityCalculator;
use Src\Domain\Leads\ValueObjects\CompanyName;
use Src\Domain\Leads\ValueObjects\CountryCode;
use Src\Domain\Leads\ValueObjects\PostalCode;

/**
 * Handler for importing a SalesViewer lead.
 *
 * Business Logic:
 * 1. Extract company data from session
 * 2. Generate fingerprint for deduplication
 * 3. Find or create LeadCompany
 * 4. Find or create Lead
 * 5. Create LeadSession
 * 6. Calculate priority based on engagement
 * 7. Auto-assign user if configured
 */
class ImportSalesViewerLeadHandler
{
    public function __construct(
        private readonly CompanyFingerprintService $fingerprintService,
        private readonly LeadPriorityCalculator $priorityCalculator,
        private readonly LeadAssignmentPolicy $assignmentPolicy,
        private readonly \Src\Application\Leads\Handlers\AssignLeadToUsersHandler $assignHandler,
    ) {}

    public function handle(ImportSalesViewerLeadCommand $command): Lead
    {
        $sessionData = $command->sessionData();
        $company = $sessionData['company'] ?? [];
        $visits = $sessionData['visits'] ?? [];

        // Extract company data
        $companyName = new CompanyName($company['name'] ?? '');
        $postalCode = new PostalCode($company['zip'] ?? '');
        $countryCode = new CountryCode($company['countryCode'] ?? 'DE');

        // Generate fingerprint for deduplication
        $fingerprint = $this->fingerprintService->buildFingerprint($companyName, $postalCode, $countryCode);

        // Find or create LeadCompany
        $leadCompany = $this->findOrCreateCompany($fingerprint->value(), $company);

        // Find or create Lead source
        $leadSource = $this->findOrCreateSource('salesviewer');

        // Find existing lead for this company or create new one
        $lead = Lead::where('company_id', $leadCompany->id)->first();
        $isNewLead = $lead === null;

        // Calculate priority based on engagement
        $visitsCount = count($visits);
        $durationSecs = (int) ($sessionData['duration_secs'] ?? $sessionData['durationSecs'] ?? 0);
        $newPriority = $this->priorityCalculator->calculatePriority($visitsCount, $durationSecs);

        if ($isNewLead) {
            $lead = $this->createLead($leadCompany, $leadSource, $company, $newPriority, $countryCode);
        } else {
            $lead = $this->updateLead($lead, $newPriority);
        }

        // Create session record
        $this->createSession($lead, $sessionData);

        // Auto-assign if not assigned
        if (! $lead->isAssigned()) {
            $this->tryAutoAssign($lead, $postalCode, $countryCode);
        }

        // Log Import Activity
        $lead->activities()->create([
            'user_id' => null, // System action
            'type' => 'system',
            'content' => $isNewLead ? 'Lead imported from SalesViewer' : 'Lead updated from SalesViewer',
            'metadata' => [
                'batch_id' => $command->batchId(),
                'visits_count' => count($visits),
                'fingerprint' => $fingerprint->value(),
            ],
        ]);

        Log::info('SalesViewer lead imported', [
            'lead_id' => $lead->id,
            'company' => $companyName->value(),
            'is_new' => $isNewLead,
            'priority' => $newPriority->value,
            'batch_id' => $command->batchId(),
        ]);

        // Geocode immediately during import (sync) if coordinates are missing
        $lead->loadMissing('mapData');

        if (
            (! $lead->mapData || ! $lead->mapData->latitude) &&
            Cache::add('geocode_dispatch_lock_'.$lead->id, true, 600)
        ) { // Lock for 10 minutes
            try {
                \Src\Infrastructure\Maps\Jobs\GeocodeLeadAddressJob::dispatchSync($lead->id);
            } catch (\Throwable $e) {
                Log::error("Failed to geocode lead {$lead->id}", ['error' => $e->getMessage()]);
            }
        }

        return $lead;
    }

    private function findOrCreateCompany(string $fingerprint, array $companyData): LeadCompany
    {
        // PHASE 1: Use SalesViewer ID as PRIMARY identifier
        if (! empty($companyData['id'])) {
            $company = LeadCompany::where('salesviewer_id', $companyData['id'])->first();

            if ($company) {
                $this->updateCompanyData($company, $companyData);

                return $company;
            }
        }

        // PHASE 2: Fallback to fingerprint during migration period
        $company = LeadCompany::where('fingerprint', $fingerprint)->first();

        if ($company) {
            // Backfill salesviewer_id if missing
            if (! $company->salesviewer_id && ! empty($companyData['id'])) {
                try {
                    $company->update(['salesviewer_id' => $companyData['id']]);
                    Log::info('Backfilled SalesViewer ID', [
                        'company_id' => $company->id,
                        'salesviewer_id' => $companyData['id'],
                    ]);
                } catch (\Illuminate\Database\QueryException $e) {
                    // Unique constraint violation - another job already set this ID
                    $company = LeadCompany::where('salesviewer_id', $companyData['id'])->first();
                }
            }

            $this->updateCompanyData($company, $companyData);

            return $company;
        }

        // PHASE 3: Create new company (queue-safe with exception handling)
        try {
            return LeadCompany::create([
                'salesviewer_id' => $companyData['id'] ?? null,
                'fingerprint' => $fingerprint,
                'name' => $companyData['name'] ?? '',
                'phone' => $companyData['phone'] ?? null,
                'email' => $companyData['email'] ?? null,
                'description' => $companyData['intro_text'] ?? null,
                'street' => $companyData['street'] ?? null,
                'city' => $companyData['city'] ?? null,
                'zip' => $companyData['zip'] ?? null,
                'state' => $companyData['state'] ?? null,
                'state_code' => $companyData['stateCode'] ?? null,
                'country' => $companyData['country'] ?? null,
                'country_code' => strtoupper($companyData['countryCode'] ?? 'DE'),
                'country_code3' => $companyData['countryCode3'] ?? null,
                'phone_code' => $companyData['phoneCode'] ?? null,
                'website' => $companyData['url'] ?? null,
                'sector' => $companyData['sector']['name'] ?? null,
                'intro' => $companyData['intro'] ?? null,
                'xing_url' => $companyData['xingUrl'] ?? null,
                'linkedin_url' => $companyData['linkedInUrl'] ?? null,
                'card_url' => $companyData['cardUrl'] ?? null,
                'is_customer' => false,
                'is_favorite' => $companyData['isFavorite'] ?? false,
                'is_competitor' => $companyData['isCompetitor'] ?? false,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Unique constraint violation - another job created this company
            if (! empty($companyData['id'])) {
                $existing = LeadCompany::where('salesviewer_id', $companyData['id'])->first();
                if ($existing) {
                    return $existing;
                }
            }

            // Fallback to fingerprint
            return LeadCompany::where('fingerprint', $fingerprint)->firstOrFail();
        }
    }

    private function updateCompanyData(LeadCompany $company, array $companyData): void
    {
        $company->update(array_filter([
            'phone' => $companyData['phone'] ?? $company->phone,
            'email' => $companyData['email'] ?? $company->email,
            'description' => $companyData['intro_text'] ?? $company->description,
            'website' => $companyData['url'] ?? $company->website,
            'sector' => $companyData['sector']['name'] ?? $company->sector,
            'xing_url' => $companyData['xingUrl'] ?? $company->xing_url,
            'linkedin_url' => $companyData['linkedInUrl'] ?? $company->linkedin_url,
        ], fn ($val) => $val !== null));
    }

    private function findOrCreateSource(string $sourceName): LeadSource
    {
        return LeadSource::firstOrCreate(
            ['name' => $sourceName],
            [
                'name' => $sourceName,
                'identifier' => \Illuminate\Support\Str::slug($sourceName),
                'active' => true,
            ]
        );
    }

    private function createLead(
        LeadCompany $company,
        LeadSource $source,
        array $companyData,
        LeadPriority $priority,
        CountryCode $countryCode,
    ): Lead {
        return Lead::create([
            'workspace_id' => $this->resolveWorkspaceFromCountry($countryCode->value()),
            'lead_source_id' => $source->id,
            'company_id' => $company->id,
            'contact_name' => $companyData['contactName'] ?? null,

            'contact_email' => null, // Specific contact person not provided by SV
            'contact_phone' => null, // Use company phone via relationship
            'status' => LeadStatus::NEW,
            'priority' => $priority,
            'is_blocked' => false,
            'is_converted' => false,
            'manually_created' => false,
            'imported_at' => now(),
        ]);
    }

    private function updateLead(Lead $lead, LeadPriority $newPriority): Lead
    {
        // Only upgrade priority, never downgrade
        if ($this->shouldUpgradePriority($lead->priority, $newPriority)) {
            $lead->priority = $newPriority;
            $lead->save();
        }

        return $lead;
    }

    private function shouldUpgradePriority(LeadPriority $current, LeadPriority $new): bool
    {
        $order = [
            LeadPriority::LOW->value => 1,
            LeadPriority::MEDIUM->value => 2,
            LeadPriority::HIGH->value => 3,
            LeadPriority::VERY_HIGH->value => 4,
        ];

        return $order[$new->value] > $order[$current->value];
    }

    private function createSession(Lead $lead, array $sessionData): LeadSession
    {
        $startedAtStr = $sessionData['startedAt'] ?? $sessionData['started_at'] ?? $sessionData['start'] ?? null;
        $startedAt = $startedAtStr ? new \DateTime($startedAtStr) : now();

        $lastActivityAtStr = $sessionData['lastActivityAt'] ?? $sessionData['last_activity_at'] ?? $sessionData['end'] ?? null;
        $lastActivityAt = $lastActivityAtStr ? new \DateTime($lastActivityAtStr) : $startedAt;

        $visits = $sessionData['visits'] ?? [];

        // Calculate clicks/visits count
        $clicks = count($visits);
        if ($clicks === 0) {
            $clicks = (int) ($sessionData['clicks'] ?? $sessionData['count'] ?? 0);
        }

        // Robust duration parsing
        $durationRaw = $sessionData['duration_secs'] ?? $sessionData['durationSecs'] ?? $sessionData['duration'] ?? 0;
        $durationSeconds = 0;

        if (is_numeric($durationRaw)) {
            $durationSeconds = (int) $durationRaw;
        } elseif (is_string($durationRaw) && str_contains($durationRaw, ':')) {
            $parts = explode(':', $durationRaw);
            if (count($parts) === 3) {
                $durationSeconds = ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
            }
        }

        // Extract referer data
        $referer = $sessionData['referer'] ?? $sessionData['referrer'] ?? [];
        $refererUrl = is_array($referer) ? ($referer['url'] ?? null) : $referer;
        $refererMedium = is_array($referer) ? ($referer['medium'] ?? null) : ($sessionData['refererMedium'] ?? null);
        $refererSource = is_array($referer) ? ($referer['source'] ?? null) : ($sessionData['refererSource'] ?? null);
        $refererTerm = is_array($referer) ? ($referer['term'] ?? null) : ($sessionData['refererTerm'] ?? null);

        $session = LeadSession::updateOrCreate(
            ['session_guid' => $sessionData['guid'] ?? $sessionData['sessionGuid'] ?? uniqid('sv_')],
            [
                'lead_id' => $lead->id,
                'started_at' => $startedAt,
                'last_activity_at' => $lastActivityAt,
                'duration_seconds' => $durationSeconds,
                'language' => $sessionData['sessionLanguage'] ?? $sessionData['language'] ?? null,
                'referer_url' => $refererUrl,
                'referer_medium' => $refererMedium,
                'referer_source' => $refererSource,
                'referer_term' => $refererTerm,
                'clicks' => $clicks,
                'raw_data' => $sessionData,
            ]
        );

        // Import individual visits
        foreach ($visits as $visitData) {
            \Src\Domain\Leads\Entities\LeadVisit::create([
                'session_id' => $session->id,
                'url' => $visitData['url'] ?? null,
                'page_title' => $visitData['page_title'] ?? $visitData['title'] ?? null,
                'referer_url' => $visitData['referer'] ?? null,
                'referer_medium' => $visitData['refererMedium'] ?? null,
                'referer_source' => $visitData['refererSource'] ?? null,
                'started_at' => isset($visitData['startedAt']) ? new \DateTime($visitData['startedAt']) : (isset($visitData['started_at']) ? new \DateTime($visitData['started_at']) : null),
                'ended_at' => isset($visitData['lastActivityAt']) ? new \DateTime($visitData['lastActivityAt']) : (isset($visitData['last_activity_at']) ? new \DateTime($visitData['last_activity_at']) : null),
                'duration_seconds' => (int) ($visitData['duration_secs'] ?? $visitData['durationSecs'] ?? 0),
            ]);
        }

        return $session;
    }

    private function tryAutoAssign(Lead $lead, PostalCode $postalCode, CountryCode $countryCode): void
    {
        // New Logic: 1. Determine Region from DB (Postal Code / Country)
        // 2. Find Users for that Region (Sales Reps) via DB
        // 3. Assign

        // This duplicates logic from AssignLeadsCommand but is needed for real-time assignment
        // ideally extracted to a Service, but for now we inline to fix urgency.

        $postalCodeValue = $postalCode->value();
        $countryCodeValue = $countryCode->value();

        $regionId = $this->determineRegionId($postalCodeValue, $countryCodeValue);

        if (! $regionId) {
            return;
        }

        // Update company region if found
        $lead->company->update(['region_id' => $regionId]);

        // Find Sales Reps for Region
        $userIds = \Illuminate\Support\Facades\DB::table('user_territories')
            ->join('users', 'user_territories.user_id', '=', 'users.id')
            ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
            ->join('roles', 'user_roles.role_id', '=', 'roles.id')
            ->where('user_territories.region_id', $regionId)
            ->where('roles.name', 'Sales Representative')
            ->pluck('user_territories.user_id')
            ->toArray();

        // Assign
        if (! empty($userIds)) {
            try {
                $command = new \Src\Application\Leads\Commands\AssignLeadToUsersCommand(
                    leadId: $lead->id,
                    userIds: $userIds,
                    assignedByUserId: null
                );

                $this->assignHandler->handle($command);
            } catch (\Throwable $e) {
                Log::error("Auto-assignment failed for lead {$lead->id}", ['error' => $e->getMessage()]);
            }
        }
    }

    private function determineRegionId(?string $zip, string $countryCode): ?int
    {
        $country = \Src\Domain\Geo\Entities\Land::where('code', $countryCode)->first();
        if (! $country) {
            return null;
        }

        $countryId = $country->id;

        // 1. Try matching by postal code range
        if ($zip) {
            $regionId = \Illuminate\Support\Facades\DB::table('postal_codes')
                ->join('regions', 'postal_codes.region_id', '=', 'regions.id')
                ->where('regions.country_id', $countryId)
                ->where('postal_codes.start_code', '<=', $zip)
                ->where('postal_codes.end_code', '>=', $zip)
                ->value('postal_codes.region_id');

            if ($regionId) {
                return (int) $regionId;
            }
        }

        // 2. Try matching by country for whole-country regions
        $regionId = \Illuminate\Support\Facades\DB::table('regions')
            ->where('country_id', $countryId)
            ->whereNotExists(function ($query) {
                $query->select(\Illuminate\Support\Facades\DB::raw(1))
                    ->from('postal_codes')
                    ->whereColumn('postal_codes.region_id', 'regions.id');
            })
            ->value('id');

        return $regionId ? (int) $regionId : null;
    }

    private function resolveWorkspaceFromCountry(string $countryCode): int
    {
        $row = DB::table('workspaces')
            ->join('countries', 'workspaces.country_id', '=', 'countries.id')
            ->where('countries.code', strtoupper($countryCode))
            ->select('workspaces.id')
            ->first();

        return $row ? (int) $row->id : 1; // Fallback to Deutschland if unknown country
    }
}
