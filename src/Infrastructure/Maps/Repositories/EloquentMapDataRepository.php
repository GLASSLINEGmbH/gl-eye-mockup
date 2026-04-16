<?php

declare(strict_types=1);

namespace Src\Infrastructure\Maps\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Repositories\MapDataRepositoryInterface;
use Src\Domain\Maps\ValueObjects\MapBounds;
use Src\Domain\Shared\ValueObjects\WorkspaceId;

final class EloquentMapDataRepository implements MapDataRepositoryInterface
{
    public function getCustomersWithCoordinates(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $offset = null,
        ?MapBounds $bounds = null,
        ?string $search = null,
        ?bool $visited = null,
        array $regionIds = [],
        ?int $restrictToUserId = null
    ): Collection {
        $query = Customer::query()
            ->join('customer_map_data', 'customers.id', '=', 'customer_map_data.customer_id')
            ->select([
                'customers.id',
                'customers.name',
                'customers.company',
                'customers.email',
                'customers.phone',
                'customers.country_id',
                'customer_map_data.latitude',
                'customer_map_data.longitude',
                'customer_map_data.map_visited',
                'customer_map_data.map_last_visited_at',
                'customer_map_data.map_shape',
                'customer_map_data.map_notes',
                'customer_map_data.cached_colors',
                'customers.industry_id',
                'customers.industry_id',
                DB::raw('MAX(COALESCE(assigned_users.name, territory_users.name)) as assigned_user_name'),
            ])
            ->leftJoin('customer_assignments', 'customers.id', '=', 'customer_assignments.customer_id')
            ->leftJoin('users as assigned_users', 'customer_assignments.assigned_user_id', '=', 'assigned_users.id')
            ->leftJoin('customer_addresses as ca_default', function ($join) {
                $join->on('customers.id', '=', 'ca_default.customer_id')
                    ->where('ca_default.is_default', true);
            })
            ->leftJoin('user_territories as cut', 'ca_default.region_id', '=', 'cut.region_id')
            ->leftJoin('users as territory_users', 'cut.user_id', '=', 'territory_users.id')
            ->leftJoin('customer_metrics', 'customers.id', '=', 'customer_metrics.customer_id')
            ->groupBy('customers.id')
            ->addSelect([
                'customer_metrics.total_orders',
                'customer_metrics.total_value',
            ])
            ->with([
                'country' => function ($q) {
                    $q->select('id', 'code');
                },
                'industry:id,name',
                'addresses' => function ($q) {
                    $q->where('is_default', true);
                },
            ])
            ->where('customers.workspace_id', $workspaceId->value())
            ->where('customers.status', 'active')
            ->whereHas('country')
            ->whereNotNull('customer_map_data.latitude')
            ->whereNotNull('customer_map_data.longitude');

        // Apply filters
        if ($visited !== null) {
            $query->where('customer_map_data.map_visited', $visited);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('customers.name', 'LIKE', "%{$search}%")
                    ->orWhere('customers.company', 'LIKE', "%{$search}%")
                    ->orWhere('customers.email', 'LIKE', "%{$search}%");
            });
        }

        if (! empty($regionIds)) {
            $query->whereHas('addresses', function ($q) use ($regionIds) {
                $q->where('is_default', true)
                    ->whereIn('region_id', $regionIds);
            });
        }

        if ($restrictToUserId) {
            $query->where(function ($q) use ($restrictToUserId) {
                $q->where('customer_assignments.assigned_user_id', $restrictToUserId)
                    ->orWhere('territory_users.id', $restrictToUserId);
            });
        }

        // Apply viewport bounds if provided AND not searching (search usually expands scope)
        // If search is provided, we might want to ignore bounds or keep them?
        // Usually, global search ignores map bounds, but filtering within view respects bounds.
        // Let's assume standard behavior: filters apply ON TOP of bounds if bounds exist.
        if ($bounds) {
            $query->whereBetween('customer_map_data.latitude', [$bounds->south, $bounds->north])
                ->whereBetween('customer_map_data.longitude', [$bounds->west, $bounds->east]);
        }

        // Apply pagination
        if ($limit !== null) {
            $query->limit($limit);
        }
        if ($offset !== null) {
            $query->offset($offset);
        }

        $query->orderBy('customers.id');

        return $query->get();
    }

    public function getLeadsWithCoordinates(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $offset = null,
        ?MapBounds $bounds = null,
        ?string $search = null,
        ?bool $visited = null,
        array $regionIds = [],
        ?int $restrictToUserId = null
    ): Collection {
        // Get Salesviewer lead source
        $leadSource = \Src\Domain\Leads\Entities\LeadSource::query()
            ->where(function ($q) {
                $q->where('name', 'Salesviewer')
                    ->orWhere('name', 'salesviewer')
                    ->orWhere('name', 'SalesViewer');
            })
            ->first();

        if (! $leadSource) {
            return collect();
        }

        // Lead companies contain the address info in this architecture
        $query = Lead::query()
            ->join('lead_map_data', 'leads.id', '=', 'lead_map_data.lead_id')
            ->select([
                'leads.id',
                'leads.contact_name',
                'leads.contact_email',
                'leads.contact_phone',
                'leads.plz_data',
                'leads.company_id',
                'lead_map_data.latitude',
                'lead_map_data.longitude',
                'lead_map_data.visited as map_visited',
                'lead_map_data.last_visited_at as map_last_visited_at',
                'lead_map_data.shape as map_shape',
                'lead_map_data.notes as map_notes',
                'lead_map_data.cached_colors',
                DB::raw('MAX(COALESCE(assigned_users.name, territory_users.name)) as assigned_user_name'),
            ])
            ->leftJoin('users as assigned_users', 'leads.assigned_to_user_id', '=', 'assigned_users.id')
            ->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
            ->leftJoin('user_territories as lut', 'lead_companies.region_id', '=', 'lut.region_id')
            ->leftJoin('users as territory_users', 'lut.user_id', '=', 'territory_users.id')
            ->groupBy('leads.id')
            ->addSelect([
                'lead_companies.name as company_name',
                'lead_companies.street as company_street',
                'lead_companies.city as company_city',
                'lead_companies.zip as company_zip',
                'lead_companies.state as company_state',
                'lead_companies.country_code as company_country_code',
                'lead_companies.is_customer as company_is_customer',
                'lead_companies.sector as company_sector',
            ])
            ->where('leads.lead_source_id', $leadSource->id)
            ->where('leads.workspace_id', $workspaceId->value())
            ->where('leads.is_blocked', false)
            ->whereNotNull('lead_map_data.latitude')
            ->whereNotNull('lead_map_data.longitude')
            ->groupBy('leads.id');

        // Apply filters
        if ($restrictToUserId) {
            $query->where(function ($q) use ($restrictToUserId) {
                $q->where('leads.assigned_to_user_id', $restrictToUserId)
                    ->orWhere('territory_users.id', $restrictToUserId);
            });
        }

        if ($visited !== null) {
            $query->where('lead_map_data.visited', $visited);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('leads.contact_name', 'LIKE', "%{$search}%")
                    ->orWhere('leads.contact_email', 'LIKE', "%{$search}%")
                    ->orWhere('lead_companies.name', 'LIKE', "%{$search}%");
            });
        }

        // Apply viewport bounds if provided
        if ($bounds) {
            $query->whereBetween('lead_map_data.latitude', [$bounds->south, $bounds->north])
                ->whereBetween('lead_map_data.longitude', [$bounds->west, $bounds->east]);
        }

        // Apply pagination
        if ($limit !== null) {
            $query->limit($limit);
        }
        if ($offset !== null) {
            $query->offset($offset);
        }

        $query->orderBy('leads.id');

        return $query->get();
    }

    public function getCustomerVisits(int $customerId): Collection
    {
        return MapVisit::query()
            ->where('visitable_type', Customer::class)
            ->where('visitable_id', $customerId)
            ->with('user:id,name')
            ->orderByDesc('visited_at')
            ->get();
    }

    public function getLeadVisits(int $leadId): Collection
    {
        return MapVisit::query()
            ->where('visitable_type', Lead::class)
            ->where('visitable_id', $leadId)
            ->with('user:id,name')
            ->orderByDesc('visited_at')
            ->get();
    }

    public function getMarkerEssentials(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $restrictCustomersToUserId = null,
        ?int $restrictLeadsToUserId = null
    ): Collection {
        // Prepare results collection
        $results = collect();

        // --- Customers ---
        $customers = Customer::query()
            ->join('customer_map_data', 'customers.id', '=', 'customer_map_data.customer_id')
            ->select([
                'customers.id',
                'customers.lead_id',
                'customers.name',
                'customers.company',
                'customers.email',
                'customer_map_data.latitude',
                'customer_map_data.longitude',
                'customer_map_data.map_shape',
                'customer_map_data.map_visited',
                'customer_map_data.map_last_visited_at',
                'customer_map_data.cached_colors',
                'customers.workspace_id',
                DB::raw('MAX(COALESCE(assigned_users.name, territory_users.name)) as assigned_user_name'),
                DB::raw('ca_default.region_id as region_id'),
            ])
            ->leftJoin('customer_assignments', 'customers.id', '=', 'customer_assignments.customer_id')
            ->leftJoin('users as assigned_users', 'customer_assignments.assigned_user_id', '=', 'assigned_users.id')
            ->leftJoin('customer_addresses as ca_default', function ($join) {
                $join->on('customers.id', '=', 'ca_default.customer_id')
                    ->where('ca_default.is_default', true);
            })
            ->leftJoin('user_territories as cut', 'ca_default.region_id', '=', 'cut.region_id')
            ->leftJoin('users as territory_users', 'cut.user_id', '=', 'territory_users.id')
            ->groupBy('customers.id')
            ->where('customers.workspace_id', $workspaceId->value())
            ->where('customers.status', 'active')
            ->whereNotNull('customer_map_data.latitude')
            ->whereNotNull('customer_map_data.longitude');

        if ($restrictCustomersToUserId) {
            $customers->where(function ($q) use ($restrictCustomersToUserId) {
                $q->where('customer_assignments.assigned_user_id', $restrictCustomersToUserId)
                    ->orWhere('territory_users.id', $restrictCustomersToUserId);
            });
        }

        if ($limit) {
            $customers->limit(intval($limit / 2));
        }

        $results = $results->concat($customers->get()->map(function ($item) {
            $item->point_type = 'customer';

            return $item;
        }));

        // --- Leads ---
        $leadSource = \Src\Domain\Leads\Entities\LeadSource::query()
            ->where(function ($q) {
                $q->where('name', 'Salesviewer')
                    ->orWhere('name', 'salesviewer')
                    ->orWhere('name', 'SalesViewer');
            })
            ->first();

        $leads = Lead::query()
            ->join('lead_map_data', 'leads.id', '=', 'lead_map_data.lead_id')
            ->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
            ->select([
                'leads.id',
                'leads.contact_name as name',
                'leads.contact_email as email',
                'lead_companies.name as company',
                'lead_map_data.latitude',
                'lead_map_data.longitude',
                'lead_map_data.shape as map_shape',
                'lead_map_data.visited as map_visited',
                'lead_map_data.last_visited_at as map_last_visited_at',
                'lead_map_data.cached_colors',
                'leads.priority',
                'leads.workspace_id',
                DB::raw('MAX(COALESCE(assigned_users.name, territory_users.name)) as assigned_user_name'),
                DB::raw('lead_companies.region_id as region_id'),
            ])
            ->leftJoin('users as assigned_users', 'leads.assigned_to_user_id', '=', 'assigned_users.id')
            ->leftJoin('user_territories as lut', 'lead_companies.region_id', '=', 'lut.region_id')
            ->leftJoin('users as territory_users', 'lut.user_id', '=', 'territory_users.id')
            ->groupBy('leads.id')
            ->whereNotNull('lead_map_data.latitude')
            ->whereNotNull('lead_map_data.longitude')
            ->where('leads.workspace_id', $workspaceId->value())
            ->where('leads.is_blocked', false);

        if ($leadSource) {
            $leads->where('leads.lead_source_id', $leadSource->id);
        }

        if ($restrictLeadsToUserId) {
            $leads->where(function ($q) use ($restrictLeadsToUserId) {
                $q->where('leads.assigned_to_user_id', $restrictLeadsToUserId)
                    ->orWhere('territory_users.id', $restrictLeadsToUserId);
            });
        }

        if ($limit) {
            $leads->limit(intval($limit / 2));
        }

        $results = $results->concat($leads->get()->map(function ($item) {
            $item->point_type = 'lead';
            
            // Map priority to color hex
            $priority = $item->priority;
            if ($priority instanceof \Src\Domain\Leads\Enums\LeadPriority) {
                 // already an enum
            } else {
                 $priority = \Src\Domain\Leads\Enums\LeadPriority::tryFrom($item->priority);
            }

            if ($priority) {
                $item->priority_color = match($priority) {
                    \Src\Domain\Leads\Enums\LeadPriority::LOW => '#9CA3AF', // gray-400
                    \Src\Domain\Leads\Enums\LeadPriority::MEDIUM => '#3B82F6', // blue-500
                    \Src\Domain\Leads\Enums\LeadPriority::HIGH => '#F97316', // orange-500
                    \Src\Domain\Leads\Enums\LeadPriority::VERY_HIGH => '#EF4444', // red-500
                };
            }

            return $item;
        }));

        return $results;
    }

    public function getMarkerEssentialsRaw(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $restrictCustomersToUserId = null,
        ?int $restrictLeadsToUserId = null
    ): array {
        // --- Customers (raw SQL) ---
        $customerBindings = [$workspaceId->value()];

        $customerRestrictionJoin = '';
        $customerRestrictionWhere = '';
        if ($restrictCustomersToUserId) {
            $customerRestrictionJoin = '
                LEFT JOIN customer_assignments ca_r ON c.id = ca_r.customer_id
                LEFT JOIN customer_addresses cad_r ON c.id = cad_r.customer_id AND cad_r.is_default = 1
                LEFT JOIN user_territories cut_r ON cad_r.region_id = cut_r.region_id
            ';
            $customerRestrictionWhere = ' AND (ca_r.assigned_user_id = ? OR cut_r.user_id = ?)';
            $customerBindings[] = $restrictCustomersToUserId;
            $customerBindings[] = $restrictCustomersToUserId;
        }

        $customerLimit = $limit ? intval($limit / 2) : 100000;
        $customerBindings[] = $customerLimit;

        $customerSql = "
            SELECT
                c.id,
                'customer' as type,
                c.name,
                c.company,
                c.email,
                cmd.latitude as lat,
                cmd.longitude as lng,
                cmd.map_visited as mapVisited,
                cmd.map_last_visited_at as mapLastVisitedAt,
                COALESCE(cmd.cached_colors, '[\"red\"]') as colors_json,
                COALESCE(
                    cmd.map_shape,
                    CASE
                        WHEN cmd.map_visited = 0 OR cmd.map_last_visited_at IS NULL THEN 'circle'
                        WHEN cmd.map_last_visited_at > DATE_SUB(NOW(), INTERVAL 1 YEAR) THEN 'triangle'
                        ELSE 'square'
                    END
                ) as mapShape,
                MAX(COALESCE(au.name, tu.name)) as assignedUser,
                cad.region_id as regionId,
                cad.street as street,
                cad.city as city,
                cad.postal_code as postalCode,
                NULL as priority_color
            FROM customers c
            INNER JOIN customer_map_data cmd ON c.id = cmd.customer_id
            LEFT JOIN customer_assignments ca ON c.id = ca.customer_id
            LEFT JOIN users au ON ca.assigned_user_id = au.id
            LEFT JOIN customer_addresses cad ON c.id = cad.customer_id AND cad.is_default = 1
            LEFT JOIN user_territories cut ON cad.region_id = cut.region_id
            LEFT JOIN users tu ON cut.user_id = tu.id
            {$customerRestrictionJoin}
            WHERE c.workspace_id = ?
              AND c.status = 'active'
              AND c.deleted_at IS NULL
              AND cmd.latitude IS NOT NULL
              AND cmd.longitude IS NOT NULL
              {$customerRestrictionWhere}
            GROUP BY c.id
            LIMIT ?
        ";

        $customerRows = DB::select($customerSql, $customerBindings);

        // --- Leads (raw SQL) ---
        $leadSource = \Src\Domain\Leads\Entities\LeadSource::query()
            ->where(function ($q) {
                $q->where('name', 'Salesviewer')
                    ->orWhere('name', 'salesviewer')
                    ->orWhere('name', 'SalesViewer');
            })
            ->first();

        $leadRows = [];
        if ($leadSource) {
            $leadBindings = [$leadSource->id, $workspaceId->value()];

            $leadRestrictionJoin = '';
            $leadRestrictionWhere = '';
            if ($restrictLeadsToUserId) {
                // The base query already joins territory_users, so we just add the WHERE
                $leadRestrictionWhere = ' AND (l.assigned_to_user_id = ? OR tu.id = ?)';
                $leadBindings[] = $restrictLeadsToUserId;
                $leadBindings[] = $restrictLeadsToUserId;
            }

            $leadLimit = $limit ? intval($limit / 2) : 100000;
            $leadBindings[] = $leadLimit;

            $leadSql = "
                SELECT
                    l.id,
                    'lead' as type,
                    l.contact_name as name,
                    lc.name as company,
                    l.contact_email as email,
                    lmd.latitude as lat,
                    lmd.longitude as lng,
                    lmd.visited as mapVisited,
                    lmd.last_visited_at as mapLastVisitedAt,
                    COALESCE(lmd.cached_colors, '[\"yellow\"]') as colors_json,
                    COALESCE(
                        lmd.shape,
                        CASE
                            WHEN lmd.visited = 0 OR lmd.last_visited_at IS NULL THEN 'circle'
                            WHEN lmd.last_visited_at > DATE_SUB(NOW(), INTERVAL 1 YEAR) THEN 'triangle'
                            ELSE 'square'
                        END
                    ) as mapShape,
                    MAX(COALESCE(au.name, tu.name)) as assignedUser,
                    lc.region_id as regionId,
                    lc.street as street,
                    lc.city as city,
                    lc.zip as postalCode,
                    CASE l.priority
                        WHEN 'low' THEN '#9CA3AF'
                        WHEN 'medium' THEN '#3B82F6'
                        WHEN 'high' THEN '#F97316'
                        WHEN 'very_high' THEN '#EF4444'
                        ELSE NULL
                    END as priority_color
                FROM leads l
                INNER JOIN lead_map_data lmd ON l.id = lmd.lead_id
                INNER JOIN lead_companies lc ON l.company_id = lc.id
                LEFT JOIN users au ON l.assigned_to_user_id = au.id
                LEFT JOIN user_territories lut ON lc.region_id = lut.region_id
                LEFT JOIN users tu ON lut.user_id = tu.id
                {$leadRestrictionJoin}
                WHERE l.lead_source_id = ?
                  AND l.workspace_id = ?
                  AND l.is_blocked = 0
                  AND lmd.latitude IS NOT NULL
                  AND lmd.longitude IS NOT NULL
                  {$leadRestrictionWhere}
                GROUP BY l.id
                LIMIT ?
            ";

            $leadRows = DB::select($leadSql, $leadBindings);
        }

        // Build arrays directly — no Eloquent, no Data objects, no Carbon
        $customers = [];
        foreach ($customerRows as $row) {
            $customers[] = [
                'id' => $row->id,
                'type' => 'customer',
                'name' => $row->name,
                'company' => $row->company,
                'email' => $row->email,
                'street' => $row->street,
                'city' => $row->city,
                'postalCode' => $row->postalCode,
                'lat' => (float) $row->lat,
                'lng' => (float) $row->lng,
                'colors' => json_decode($row->colors_json, true) ?: ['red'],
                'mapVisited' => (bool) $row->mapVisited,
                'mapLastVisitedAt' => $row->mapLastVisitedAt,
                'mapShape' => $row->mapShape,
                'assignedUser' => $row->assignedUser,
                'regionId' => $row->regionId ? (int) $row->regionId : null,
                'priority_color' => null,
            ];
        }

        $leads = [];
        foreach ($leadRows as $row) {
            $leads[] = [
                'id' => $row->id,
                'type' => 'lead',
                'name' => $row->name,
                'company' => $row->company,
                'email' => $row->email,
                'street' => $row->street,
                'city' => $row->city,
                'postalCode' => $row->postalCode,
                'lat' => (float) $row->lat,
                'lng' => (float) $row->lng,
                'colors' => json_decode($row->colors_json, true) ?: ['yellow'],
                'mapVisited' => (bool) $row->mapVisited,
                'mapLastVisitedAt' => $row->mapLastVisitedAt,
                'mapShape' => $row->mapShape,
                'assignedUser' => $row->assignedUser,
                'regionId' => $row->regionId ? (int) $row->regionId : null,
                'priority_color' => $row->priority_color,
            ];
        }

        return [
            'customers' => $customers,
            'leads' => $leads,
        ];
    }

    public function getTotalCustomersWithCoordinatesCount(WorkspaceId $workspaceId, ?int $restrictToUserId = null): int
    {
        $query = Customer::query()
            ->join('customer_map_data', 'customers.id', '=', 'customer_map_data.customer_id')
            ->where('customers.workspace_id', $workspaceId->value())
            ->where('customers.status', 'active')
            ->whereHas('country')
            ->whereNotNull('customer_map_data.latitude')
            ->whereNotNull('customer_map_data.longitude');

        if ($restrictToUserId) {
            $query->leftJoin('customer_assignments', 'customers.id', '=', 'customer_assignments.customer_id')
                ->leftJoin('customer_addresses as ca_default', function ($join) {
                    $join->on('customers.id', '=', 'ca_default.customer_id')
                        ->where('ca_default.is_default', true);
                })
                ->leftJoin('user_territories as cut', 'ca_default.region_id', '=', 'cut.region_id')
                ->leftJoin('users as territory_users', 'cut.user_id', '=', 'territory_users.id')
                ->where(function ($q) use ($restrictToUserId) {
                    $q->where('customer_assignments.assigned_user_id', $restrictToUserId)
                        ->orWhere('territory_users.id', $restrictToUserId);
                });
        }

        return $query->count();
    }

    public function getTotalLeadsWithCoordinatesCount(WorkspaceId $workspaceId, ?int $restrictToUserId = null): int
    {
        $leadSource = \Src\Domain\Leads\Entities\LeadSource::query()
            ->where(function ($q) {
                $q->where('name', 'Salesviewer')
                    ->orWhere('name', 'salesviewer')
                    ->orWhere('name', 'SalesViewer');
            })
            ->first();

        if (! $leadSource) {
            return 0;
        }

        $query = Lead::query()
            ->join('lead_map_data', 'leads.id', '=', 'lead_map_data.lead_id')
            ->where('leads.lead_source_id', $leadSource->id)
            ->where('leads.workspace_id', $workspaceId->value())
            ->where('leads.is_blocked', false)
            ->whereNotNull('lead_map_data.latitude')
            ->whereNotNull('lead_map_data.longitude');

        if ($restrictToUserId) {
            $query->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
                ->leftJoin('user_territories as lut', 'lead_companies.region_id', '=', 'lut.region_id')
                ->leftJoin('users as territory_users', 'lut.user_id', '=', 'territory_users.id')
                ->where(function ($q) use ($restrictToUserId) {
                    $q->where('leads.assigned_to_user_id', $restrictToUserId)
                        ->orWhere('territory_users.id', $restrictToUserId);
                });
        }

        return $query->count();
    }
}
