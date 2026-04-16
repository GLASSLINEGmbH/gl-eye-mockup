<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Support\Facades\DB;
use Src\Application\Leads\Queries\GetLeadsDashboardDataQuery;
use Src\Domain\Leads\Entities\Lead;

class GetLeadsDashboardDataHandler
{
    public function handle(GetLeadsDashboardDataQuery $query): array
    {
        $workspaceId = $query->workspaceId;
        $user = \Src\Domain\Users\Entities\User::find($query->userId);

        // Safety check
        if (! $user) {
            return []; // Should not happen
        }

        $isSales = $user->isSales();

        // 1. Import Stats (Today, Week, Month, Total)
        // If Sales: filter by assigned_to_user_id
        $statsQuery = fn () => Lead::query()
            ->when(!$query->showAllWorkspaces, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->when($isSales, fn ($q) => $q->where('assigned_to_user_id', $user->id));

        $importStats = [
            'today' => $statsQuery()->where('imported_at', '>=', now()->startOfDay())->count(),
            'this_week' => $statsQuery()->where('imported_at', '>=', now()->startOfWeek())->count(),
            'this_month' => $statsQuery()->where('imported_at', '>=', now()->startOfMonth())->count(),
            'total' => $statsQuery()->whereNotNull('imported_at')->count(),
        ];

        // 2. Activities Feed
        // If Sales: Only show activities for leads assigned to them OR where they are the actor?
        // Usually, sales wants to see what happened to THEIR leads.
        $activities = \Src\Domain\Leads\Entities\LeadActivity::with(['user', 'lead', 'lead.company'])
            ->whereHas('lead', function ($q) use ($workspaceId, $isSales, $user, $query) {
                if (!$query->showAllWorkspaces) {
                    $q->where('workspace_id', $workspaceId);
                }
                if ($isSales) {
                    $q->where('assigned_to_user_id', $user->id);
                }
            })
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'lead_id' => $activity->lead_id,
                    'lead_company_name' => $activity->lead->company_name ?? $activity->lead->company?->name ?? 'Unbekannt',
                    'lead_is_customer' => false,
                    'user_id' => $activity->user_id,
                    'user_name' => $activity->user->name ?? 'System',
                    'type' => $activity->type,
                    'activity_type' => $activity->type,
                    'old_value' => $activity->old_value,
                    'new_value' => $activity->new_value,
                    'content' => $activity->content,
                    'metadata' => $activity->metadata,
                    'created_at' => $activity->created_at->format('Y-m-d H:i:s'),
                    'human_time' => $activity->created_at->diffForHumans(),
                ];
            })
            ->toArray();

        // 3. Import History
        // Sales reps don't import, so they might not need this. But if we show it, maybe show all or none?
        // User requirements: "dashboard info should have". Let's show it for now, but they can't trigger it.
        // Actually, if they can't import, this is less relevant. But keeping it readonly is fine.
        $importHistory = \Src\Domain\Leads\Entities\ImportLog::latest()
            ->take(10)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'title' => $log->title ?? 'Import',
                    'status' => $log->status,
                    'total_items' => $log->total_items ?? 0,
                    'processed_items' => $log->processed_items ?? 0,
                    'errors' => $log->errors ?? 0,
                    'started_at' => $log->started_at?->format('Y-m-d H:i:s'),
                    'completed_at' => $log->completed_at?->format('Y-m-d H:i:s'),
                    'duration_seconds' => $log->completed_at
                        ? $log->started_at->diffInSeconds($log->completed_at)
                        : $log->started_at->diffInSeconds(now()),
                    'summary' => $log->metadata,
                ];
            })
            ->toArray();

        // REFACTOR: Use aggregate queries instead of loading all leads per user
        // Get all relevant users
        $allRelevantUsers = \Src\Domain\Users\Entities\User::query()
            ->when(!$query->showAllWorkspaces, fn ($q) => $q->whereHas('workspaces', fn ($sq) => $sq->where('workspaces.id', $workspaceId)))
            ->whereHas('roles', fn ($q) => $q->where('name', 'Sales Representative'))
            ->when($isSales, fn ($q) => $q->where('id', $user->id))
            ->get(['id', 'name', 'email', 'avatar']);

        // Get lead counts per user using aggregate query
        $userLeadStats = Lead::query()
            ->when(!$query->showAllWorkspaces, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->whereNotNull('assigned_to_user_id')
            ->selectRaw("
                assigned_to_user_id,
                COUNT(*) as total,
                SUM(status = 'new') as status_new,
                SUM(status = 'in_progress') as status_in_progress,
                SUM(status = 'interested') as status_interested,
                SUM(status = 'converted') as status_converted,
                SUM(status = 'no_interest') as status_no_interest
            ")
            ->groupBy('assigned_to_user_id')
            ->get()
            ->keyBy('assigned_to_user_id');

        // Also get counts from pivot table (lead_user)
        $pivotLeadStats = DB::table('lead_user')
            ->join('leads', 'leads.id', '=', 'lead_user.lead_id')
            ->when(!$query->showAllWorkspaces, fn ($q) => $q->where('leads.workspace_id', $workspaceId))
            ->selectRaw("
                lead_user.user_id,
                COUNT(DISTINCT leads.id) as total,
                SUM(leads.status = 'new') as status_new,
                SUM(leads.status = 'in_progress') as status_in_progress,
                SUM(leads.status = 'interested') as status_interested,
                SUM(leads.status = 'converted') as status_converted,
                SUM(leads.status = 'no_interest') as status_no_interest
            ")
            ->groupBy('lead_user.user_id')
            ->get()
            ->keyBy('user_id');

        // Merge stats for each user
        $topAnsprechpartner = $allRelevantUsers->map(function ($u) use ($userLeadStats, $pivotLeadStats) {
            $directStats = $userLeadStats->get($u->id);
            $pivotStats = $pivotLeadStats->get($u->id);

            // Combine stats (avoiding double counting would require more complex logic,
            // but for now we'll use direct assignment as primary)
            $total = (int) ($directStats->total ?? 0);
            $converted = (int) ($directStats->status_converted ?? 0);

            $statusCounts = [
                'neu' => (int) ($directStats->status_new ?? 0),
                'in_bearbeitung' => (int) ($directStats->status_in_progress ?? 0),
                'interesse' => (int) ($directStats->status_interested ?? 0),
                'konvertiert' => $converted,
                'kein_interesse' => (int) ($directStats->status_no_interest ?? 0),
            ];

            return [
                'id' => $u->id,
                'name' => $u->name,
                'avatar_url' => $u->avatar_url,
                'email' => $u->email,
                'total_leads' => $total,
                'converted' => $converted,
                'conversion_rate' => $total > 0 ? round(($converted / $total) * 100, 1) : 0,
                'status_counts' => $statusCounts,
                'leads' => [], // Don't load individual leads in list view for performance
            ];
        })->sortByDesc('total_leads')->values();

        return [
            'import_stats' => $importStats,
            'import_history' => $importHistory,
            'activities' => $activities,
            'top_ansprechpartner' => $topAnsprechpartner->toArray(),
        ];
    }
}
