<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Queries\GetLeadStatsQuery;
use Src\Domain\Leads\Entities\Lead;

class GetLeadStatsHandler
{
    public function handle(GetLeadStatsQuery $query): array
    {
        $stats = Lead::query()
            ->when(!$query->showAllWorkspaces, fn($q) => $q->where('workspace_id', $query->workspaceId))
            ->selectRaw("
                count(*) as `total`,
                sum(status = 'new') as `new_count`,
                sum(status = 'in_progress') as `in_progress_count`,
                sum(status = 'interested') as `interested_count`,
                sum(status = 'converted') as `converted_count`,
                sum(status = 'no_interest') as `no_interest_count`,
                sum(priority = 'very_high') as `very_high_priority`,
                sum(priority = 'high') as `high_priority`,
                sum(priority = 'medium') as `medium_priority`,
                sum(priority = 'low') as `low_priority`,
                sum(is_blocked = 1) as `blocked`
            ")
            ->first();

        // Count existing customers (leads where company is_customer = true)
        $existingCustomers = Lead::query()
            ->when(!$query->showAllWorkspaces, fn($q) => $q->where('workspace_id', $query->workspaceId))
            ->whereHas('company', fn ($q) => $q->where('is_customer', true))
            ->count();

        // Map to frontend expected keys (German/Legacy)
        return [
            'total' => (int) ($stats->total ?? 0),
            'new' => (int) ($stats->new_count ?? 0),
            'in_bearbeitung' => (int) ($stats->in_progress_count ?? 0),
            'interesse' => (int) ($stats->interested_count ?? 0),
            'konvertiert' => (int) ($stats->converted_count ?? 0),
            'kein_interesse' => (int) ($stats->no_interest_count ?? 0),
            'very_high_priority' => (int) ($stats->very_high_priority ?? 0),
            'high_priority' => (int) ($stats->high_priority ?? 0),
            'medium_priority' => (int) ($stats->medium_priority ?? 0),
            'low_priority' => (int) ($stats->low_priority ?? 0),
            'blocked' => (int) ($stats->blocked ?? 0),
            'existing_customers' => $existingCustomers,
        ];
    }
}
