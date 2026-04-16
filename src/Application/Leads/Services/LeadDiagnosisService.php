<?php

declare(strict_types=1);

namespace Src\Application\Leads\Services;

use Illuminate\Support\Facades\DB;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Enums\LeadStatus;

final class LeadDiagnosisService
{
    public function diagnose(int $workspaceId): array
    {
        return [
            'unassigned' => $this->checkUnassigned($workspaceId),
            'duplicates' => $this->checkDuplicates($workspaceId),
            'missing_data' => $this->checkMissingData($workspaceId),
            'zombies' => $this->checkZombies($workspaceId),
            'geocoding' => $this->checkGeocoding($workspaceId),
            'invalid_assignments' => $this->checkInvalidAssignments($workspaceId),
            'missing_stats' => $this->checkMissingStats($workspaceId),
            'wrong_assignments' => $this->checkWrongAssignments($workspaceId),
        ];
    }

    private function checkUnassigned(int $workspaceId): array
    {
        $query = Lead::where('workspace_id', $workspaceId)
            ->whereNull('assigned_to_user_id');

        $count = $query->count();
        $unassignedLeads = (clone $query)->with('company')->limit(2000)->get();

        $noCompany = 0;
        $companyNoRegion = 0;
        $regionMismatch = 0;
        $orphanedRegion = 0;

        // Cache regions and territories
        $allRegions = \Src\Domain\Geo\Entities\Region::pluck('id', 'name')->toArray();
        $regionsWithUsers = DB::table('user_territories')->distinct()->pluck('region_id')->toArray();
        $regionsWithUsersMap = array_fill_keys($regionsWithUsers, true);

        $examples = [];
        $limit = 50;

        foreach ($unassignedLeads as $lead) {
            $reason = null;

            if (! $lead->company) {
                $noCompany++;
                $reason = 'Keine Firmendaten';
            } elseif (empty($lead->company->state)) {
                $companyNoRegion++;
                $reason = 'Kein Bundesland/Region';
            } elseif (! isset($allRegions[$lead->company->state])) {
                $regionMismatch++;
                $reason = "Region unbekannt: '{$lead->company->state}'";
            } else {
                $regionId = $allRegions[$lead->company->state];
                if (! isset($regionsWithUsersMap[$regionId])) {
                    $orphanedRegion++;
                    $reason = "Verwaiste Region: '{$lead->company->state}'";
                }
            }

            // Collect examples if we haven't reached the limit and a reason was found
            if ($reason && count($examples) < $limit) {
                $examples[] = [
                    'id' => $lead->id,
                    'company_name' => $lead->company->name ?? 'Unknown',
                    'city' => $lead->company->city ?? '-',
                    'state' => $lead->company->state ?? '-',
                    'reason' => $reason,
                ];
            }
        }

        // If we didn't iterate all leads (due to count mismatch vs limit, or other reasons),
        // the remaining are likely "other" (valid region+user but just unassigned)
        $analyzed = $noCompany + $companyNoRegion + $regionMismatch + $orphanedRegion;
        $validButUnassigned = $count - $analyzed;
        if ($validButUnassigned < 0) {
            $validButUnassigned = 0;
        }

        return [
            'count' => $count,
            'breakdown' => [
                'no_company_data' => $noCompany,
                'company_no_region' => $companyNoRegion,
                'region_mismatch' => $regionMismatch,
                'orphaned_region' => $orphanedRegion,
                'valid_but_unassigned' => $validButUnassigned,
                'examples' => $examples,
            ],
        ];
    }

    private function checkDuplicates(int $workspaceId): array
    {
        // Check for duplicate Company Names
        $duplicates = DB::table('leads')
            ->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
            ->where('leads.workspace_id', $workspaceId)
            ->select('lead_companies.name', DB::raw('count(*) as count'))
            ->groupBy('lead_companies.name')
            ->having('count', '>', 1)
            ->limit(20)
            ->get();

        return [
            'count' => $duplicates->sum('count') - $duplicates->count(), // Estimate of redundant records
            'groups' => $duplicates->toArray(),
        ];
    }

    private function checkMissingData(int $workspaceId): array
    {
        $baseQuery = Lead::where('workspace_id', $workspaceId);

        return [
            'count' => (clone $baseQuery)->where(
                fn ($q) => $q->whereNull('contact_email')->orWhereNull('contact_phone')
            )->count(),
            'fields' => [
                'email' => (clone $baseQuery)->whereNull('contact_email')->count(),
                'phone' => (clone $baseQuery)->whereNull('contact_phone')->count(),
            ],
        ];
    }

    private function checkZombies(int $workspaceId): array
    {
        // Leads created > 90 days ago, Status != Closed/Converted, No activity > 90 days
        $threshold = now()->subDays(90);

        $count = Lead::where('workspace_id', $workspaceId)
            ->where('created_at', '<', $threshold)
            ->whereNotIn('status', [LeadStatus::CONVERTED, LeadStatus::NO_INTEREST]) // Assuming these are "closed"
            ->where('updated_at', '<', $threshold) // Simple activity proxy
            ->count();

        return [
            'count' => $count,
            'criteria' => '> 90 days inactive',
        ];
    }

    private function checkGeocoding(int $workspaceId): array
    {
        // Leads having address but missing coordinates
        $count = Lead::where('workspace_id', $workspaceId)
            ->whereHas(
                'company',
                fn ($q) => $q->whereNotNull('city')->whereNotNull('street')
            )
            ->whereDoesntHave('mapData') // Or mapData where lat is null
            ->count();

        return [
            'count' => $count,
            'breakdown' => 'missing_coordinates',
        ];
    }

    public function archiveZombies(int $workspaceId): int
    {
        $threshold = now()->subDays(90);

        return Lead::where('workspace_id', $workspaceId)
            ->where('created_at', '<', $threshold)
            ->whereNotIn('status', [LeadStatus::CONVERTED, LeadStatus::NO_INTEREST])
            ->where('updated_at', '<', $threshold)
            ->update(['status' => LeadStatus::NO_INTEREST]);
    }

    public function retryGeocoding(int $workspaceId): int
    {
        $leads = Lead::where('workspace_id', $workspaceId)
            ->whereHas('company', fn ($q) => $q->whereNotNull('city')->whereNotNull('street'))
            ->whereDoesntHave('mapData')
            ->limit(100) // Process in chunks to avoid flooding
            ->get();

        $count = 0;
        foreach ($leads as $lead) {
            \Src\Infrastructure\Maps\Jobs\GeocodeLeadAddressJob::dispatch($lead->id);
            $count++;
        }

        return $count;
    }

    private function checkInvalidAssignments(int $workspaceId): array
    {
        // Leads assigned to users who have access_to_leads = false
        $count = Lead::where('workspace_id', $workspaceId)
            ->whereHas('assignedTo', fn ($q) => $q->whereDoesntHave('roles', fn ($rq) => $rq->where('name', 'Sales Representative')))
            ->count();

        return [
            'count' => $count,
            'criteria' => 'assigned to users without access',
        ];
    }

    public function cleanInvalidAssignments(int $workspaceId): int
    {
        // 1. Unassign invalid PRIMARY users (Bulk Update)
        $updated = DB::table('leads')
            ->join('users', 'leads.assigned_to_user_id', '=', 'users.id')
            ->where('leads.workspace_id', $workspaceId)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('user_roles')
                    ->join('roles', 'user_roles.role_id', '=', 'roles.id')
                    ->whereColumn('users.id', 'user_roles.user_id')
                    ->where('roles.name', 'Sales Representative');
            })
            ->update(['leads.assigned_to_user_id' => null]);

        // 2. Detach invalid PIVOT users (Bulk Delete)
        // Find users who are NOT Sales Representatives
        $invalidUserIds = DB::table('users')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('user_roles')
                    ->join('roles', 'user_roles.role_id', '=', 'roles.id')
                    ->whereColumn('users.id', 'user_roles.user_id')
                    ->where('roles.name', 'Sales Representative');
            })
            ->pluck('id');

        $deleted = 0;
        if ($invalidUserIds->isNotEmpty()) {
            $deleted = DB::table('lead_user')
                ->whereIn('user_id', $invalidUserIds)
                ->whereIn('lead_id', function ($query) use ($workspaceId) {
                    $query->select('id')->from('leads')->where('workspace_id', $workspaceId);
                })
                ->delete();
        }

        return $updated + $deleted;
    }

    private function checkMissingStats(int $workspaceId): array
    {
        // Check for sessions that have Visits but 0 Clicks/Duration
        $count = DB::table('lead_sessions')
            ->join('leads', 'lead_sessions.lead_id', '=', 'leads.id')
            ->join('lead_visits', 'lead_sessions.id', '=', 'lead_visits.session_id')
            ->where('leads.workspace_id', $workspaceId)
            ->where(function ($q) {
                $q->where('lead_sessions.clicks', 0)
                    ->orWhereNull('lead_sessions.clicks');
            })
            ->select('lead_sessions.id')
            ->distinct() // multiple visits per session
            ->count();

        // Also check if we can populate from raw_data if visits are missing entirely?
        // For now, let's focus on the re-calc from visits which covers the specific import issue.

        return [
            'count' => $count,
            'criteria' => 'Sessions with visits but no stats',
        ];
    }

    public function fixMissingStats(int $workspaceId): int
    {
        // Bulk update lead_sessions from lead_visits aggregation
        // We use a JOIN update.

        $affected = DB::update('
            UPDATE lead_sessions s
            JOIN (
                SELECT session_id, COUNT(*) as visit_count, SUM(COALESCE(duration_seconds, 0)) as total_duration
                FROM lead_visits
                GROUP BY session_id
            ) v ON s.id = v.session_id
            JOIN leads l ON s.lead_id = l.id
            SET 
                s.clicks = v.visit_count,
                s.duration_seconds = v.total_duration
            WHERE 
                l.workspace_id = ?
                AND (s.clicks = 0 OR s.clicks IS NULL)
        ', [$workspaceId]);

        return $affected;
    }

    private function checkWrongAssignments(int $workspaceId): array
    {
        // Find leads assigned to users who don't have access to that lead's region
        $wrongCount = 0;
        $examples = [];
        $limit = 20;

        $leads = Lead::where('workspace_id', $workspaceId)
            ->whereNotNull('assigned_to_user_id')
            ->whereHas('company', function ($q) {
                $q->whereNotNull('region_id');
            })
            ->with(['company.region', 'assignedTo'])
            ->get();

        foreach ($leads as $lead) {
            $regionId = $lead->company->region_id;

            // Get valid user IDs for this region
            $validUserIds = DB::table('user_territories')
                ->join('users', 'user_territories.user_id', '=', 'users.id')
                ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->join('roles', 'user_roles.role_id', '=', 'roles.id')
                ->where('user_territories.region_id', $regionId)
                ->where('roles.name', 'Sales Representative')
                ->pluck('user_territories.user_id')
                ->toArray();

            // Check if current assignment is NOT in the valid list
            if (! in_array($lead->assigned_to_user_id, $validUserIds)) {
                $wrongCount++;

                if (count($examples) < $limit) {
                    $examples[] = [
                        'id' => $lead->id,
                        'company_name' => $lead->company->name ?? 'Unknown',
                        'region' => $lead->company->region->name ?? '-',
                        'assigned_to' => $lead->assignedTo->name ?? 'User #'.$lead->assigned_to_user_id,
                        'reason' => 'Benutzer hat keinen Zugriff auf diese Region',
                    ];
                }
            }
        }

        return [
            'count' => $wrongCount,
            'description' => 'Leads zugewiesen an Benutzer außerhalb ihres Gebiets',
            'examples' => $examples,
        ];
    }
}
