<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final class EloquentLeadsRepository implements LeadsRepositoryInterface
{
    public function findById(int $id): ?Lead
    {
        return Lead::find($id);
    }

    public function findByEmail(string $email): ?Lead
    {
        return Lead::where('contact_email', $email)->first();
    }

    public function findByWorkspace(int $workspaceId): Collection
    {
        return Lead::byWorkspace($workspaceId)->get();
    }

    public function search(
        int $workspaceId,
        ?string $searchQuery = null,
        array|string|null $status = null,
        array|int|null $assignedToUserId = null,
        array|string|null $priority = null,
        array|string|null $country = null,
        array|string|null $state = null,
        array|string|null $region = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        string $sort = 'created_at',
        string $direction = 'desc',
        int $perPage = 15,
        bool $showAllWorkspaces = false
    ): LengthAwarePaginator {
        $query = Lead::query()
            ->when(! $showAllWorkspaces, fn ($q) => $q->byWorkspace($workspaceId))
            ->with(['company.region', 'leadSource', 'assignedTo', 'assignedUsers', 'workspace'])
            ->withSum('sessions', 'clicks')
            ->withSum('sessions', 'duration_seconds')
            ->when($dateFrom, function ($q) use ($dateFrom) {
                $q->where('created_at', '>=', $dateFrom.' 00:00:00');
            })
            ->when($dateTo, function ($q) use ($dateTo) {
                $q->where('created_at', '<=', $dateTo.' 23:59:59');
            })
            ->when($searchQuery, function ($q) use ($searchQuery) {
                // Search across contact and company
                $q->where(function ($sub) use ($searchQuery) {
                    $sub->where('contact_name', 'like', "%{$searchQuery}%")
                        ->orWhere('contact_email', 'like', "%{$searchQuery}%")
                        ->orWhereHas('company', function ($companyQ) use ($searchQuery) {
                            $companyQ->where('name', 'like', "%{$searchQuery}%");
                        });
                });
            })
            ->when($status, function ($q) use ($status) {
                if (is_array($status)) {
                    $q->whereIn('status', $status);
                } else {
                    $q->where('status', $status);
                }
            })
            ->when($priority, function ($q) use ($priority) {
                if (is_array($priority)) {
                    $q->whereIn('priority', $priority);
                } else {
                    $q->where('priority', $priority);
                }
            })
            ->when($assignedToUserId, function ($q) use ($assignedToUserId) {
                // Handling specific unassigned reasons
                if ($assignedToUserId === 'unassigned') {
                    $q->whereNull('assigned_to_user_id');
                } elseif ($assignedToUserId === 'unassigned_no_company') {
                    $q->whereNull('assigned_to_user_id')
                        ->whereDoesntHave('company');
                } elseif ($assignedToUserId === 'unassigned_no_region') {
                    $q->whereNull('assigned_to_user_id')
                        ->whereHas('company', function ($cq) {
                            $cq->whereNull('state')->orWhere('state', '');
                        });
                } elseif ($assignedToUserId === 'unassigned_region_mismatch') {
                    // State exists but no mapped region_id or region doesn't exist
                    $q->whereNull('assigned_to_user_id')
                        ->whereHas('company', function ($cq) {
                            $cq->whereNotNull('state')->where('state', '!=', '')
                                ->whereDoesntHave('region');
                        });
                } elseif ($assignedToUserId === 'unassigned_orphaned_region') {
                    // Valid region but no users assigned to this territory
                    $q->whereNull('assigned_to_user_id')
                        ->whereHas('company.region', function ($rq) {
                            $rq->whereNotIn('id', \Illuminate\Support\Facades\DB::table('user_territories')->select('region_id'));
                        });
                } elseif ($assignedToUserId === 'unassigned_valid') {
                    // Valid region AND has users assigned to territory, but lead itself is unassigned
                    $q->whereNull('assigned_to_user_id')
                        ->whereHas('company.region', function ($rq) {
                            $rq->whereIn('id', \Illuminate\Support\Facades\DB::table('user_territories')->select('region_id'));
                        });
                } elseif (is_array($assignedToUserId)) {
                    // Check if 'unassigned' is in the array
                    if (in_array('unassigned', $assignedToUserId)) {
                        $q->where(function ($sub) use ($assignedToUserId) {
                            $sub->whereNull('assigned_to_user_id')
                                ->orWhereIn('assigned_to_user_id', array_filter($assignedToUserId, fn ($v) => $v !== 'unassigned'))
                                ->orWhereHas('assignedUsers', function ($uq) use ($assignedToUserId) {
                                    $uq->whereIn('users.id', array_filter($assignedToUserId, fn ($v) => $v !== 'unassigned'));
                                });
                        });
                    } else {
                        // Check logic: find by pivot table for leads assigned to ANY of the users
                        // OR assigned_to_user_id (legacy)
                        $q->where(function ($sub) use ($assignedToUserId) {
                            $sub->whereIn('assigned_to_user_id', $assignedToUserId)
                                ->orWhereHas('assignedUsers', function ($uq) use ($assignedToUserId) {
                                    $uq->whereIn('users.id', $assignedToUserId);
                                });
                        });
                    }
                } else {
                    $q->where(function ($sub) use ($assignedToUserId) {
                        $sub->where('assigned_to_user_id', $assignedToUserId)
                            ->orWhereHas('assignedUsers', function ($uq) use ($assignedToUserId) {
                                $uq->where('users.id', $assignedToUserId);
                            });
                    });
                }
            })
            ->when($country, function ($q) use ($country) {
                $q->whereHas('company', function ($cq) use ($country) {
                    if (is_array($country)) {
                        $cq->whereIn('country_code', $country);
                    } else {
                        $cq->where('country_code', $country);
                    }
                });
            })
            ->when($state, function ($q) use ($state) {
                $q->whereHas('company', function ($cq) use ($state) {
                    if (is_array($state)) {
                        $cq->whereIn('state', $state);
                    } else {
                        $cq->where('state', $state);
                    }
                });
            });

        // Enforce Visibility Scope for Non-Admins - check BEFORE query building
        $user = auth()->user();
        $isAdmin = $user && $user->roles()->whereIn('name', ['Admin', 'Super Admin'])->exists();

        if (! $isAdmin && $user) {
            // Pre-fetch territory IDs to avoid N+1 query
            $userTerritoryIds = $user->territories()->pluck('regions.id')->toArray();

            $query->where(function ($q) use ($user, $userTerritoryIds) {
                // 1. Direct Assignment
                $q->where('assigned_to_user_id', $user->id)
                    // 2. Pivot Assignment
                    ->orWhereHas('assignedUsers', function ($uq) use ($user) {
                        $uq->where('users.id', $user->id);
                    });

                // 3. Territory Assignment (Region match) - only if user has territories
                if (! empty($userTerritoryIds)) {
                    $q->orWhereHas('company.region', function ($rq) use ($userTerritoryIds) {
                        $rq->whereIn('id', $userTerritoryIds);
                    });
                }
            });
        }

        // Apply region filter
        $query->when($region, function ($q) use ($region) {
            $q->whereHas('company.region', function ($rq) use ($region) {
                if (is_array($region)) {
                    $rq->whereIn('name', $region);
                } else {
                    $rq->where('name', $region);
                }
            });
        });

        if ($sort === 'priority') {
            $query->orderByRaw("
                CASE priority
                    WHEN 'very_high' THEN 4
                    WHEN 'high' THEN 3
                    WHEN 'medium' THEN 2
                    WHEN 'low' THEN 1
                    ELSE 0
                END {$direction}
            ");
        } else {
            $query->orderBy($sort, $direction);
        }

        return $query->distinct()->paginate($perPage);
    }

    public function getRecentByWorkspace(int $workspaceId, int $limit = 5): Collection
    {
        return Lead::byWorkspace($workspaceId)
            ->with(['company'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function save(Lead $lead): void
    {
        $lead->save();
    }

    public function delete(Lead $lead): void
    {
        $lead->delete();
    }

    public function all(): Collection
    {
        return Lead::all();
    }
}
