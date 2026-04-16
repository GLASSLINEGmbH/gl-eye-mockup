<?php

declare(strict_types=1);

namespace Src\Infrastructure\Customers\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;
use Src\Domain\Users\Entities\User;

final class EloquentCustomerRepository implements CustomerRepositoryInterface
{
    public function findById(int $id): ?Customer
    {
        return Customer::find($id);
    }

    public function findByEmail(string $email): ?Customer
    {
        return Customer::where('email', $email)->first();
    }

    public function findByWorkspace(int $workspaceId): Collection
    {
        return Customer::where('workspace_id', $workspaceId)
            ->with(['customerType', 'industry', 'country', 'addresses', 'preference'])
            ->get();
    }

    public function searchByWorkspace(int $workspaceId, ?string $searchQuery = null, ?int $limit = null): Collection
    {
        $query = Customer::where('workspace_id', $workspaceId)
            ->active() // Only load active customers to reduce memory (uses scopeActive which filters by status)
            ->with([
                'customerType' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'industry' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'country' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                // Only load primary/default address to reduce memory
                'addresses' => function ($q) {
                    $q->where('is_default', true)
                        ->select(['id', 'customer_id', 'street', 'city', 'postal_code', 'state', 'country_id', 'is_default'])
                        ->limit(1);
                },
                'preference' => function ($q) {
                    $q->select(['id', 'customer_id', 'preferred_contact_method']);
                },
                'paymentTermType',
                'deliveryTermType',
                'shippingMethodType',
            ])
            ->orderBy('company')
            ->orderBy('name');

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('name', 'LIKE', "%{$searchQuery}%")
                    ->orWhere('company', 'LIKE', "%{$searchQuery}%")
                    ->orWhere('email', 'LIKE', "%{$searchQuery}%");
            });
        }

        // Enforce Visibility Scope for Non-Admins
        $user = auth()->user();
        if ($user && ! $user->roles()->whereIn('name', ['Admin', 'Super Admin'])->exists()) {
            $query->where(function ($q) use ($user) {
                $q->where('account_manager_id', $user->id)
                    ->orWhereHas('regions', function ($rq) use ($user) {
                        $rq->whereIn('regions.id', $user->territories()->pluck('regions.id'));
                    });
            });
        }

        // Apply limit if provided (for offer creation, we don't need all customers)
        if ($limit !== null) {
            $query->limit($limit);
        } elseif ($searchQuery === null) {
            // If no search query and no limit specified, default to 200 customers max
            $query->limit(200);
        }

        return $query->get();
    }

    public function getSuggestedByWorkspace(int $workspaceId, int $limit = 5): Collection
    {
        return Customer::where('workspace_id', $workspaceId)
            ->active() // Only load active customers (uses scopeActive which filters by status)
            ->with([
                'customerType' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'industry' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'country' => function ($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'addresses' => function ($q) {
                    $q->where('is_default', true)
                        ->select(['id', 'customer_id', 'street', 'city', 'postal_code', 'state', 'country_id', 'is_default'])
                        ->limit(1);
                },
                'preference' => function ($q) {
                    $q->select(['id', 'customer_id', 'preferred_contact_method']);
                },
                'paymentTermType',
                'deliveryTermType',
                'shippingMethodType',
            ])
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function paginateWithFilters(ListCustomersQuery $query): LengthAwarePaginator
    {
        $eloquentQuery = Customer::query()
            ->with(['customerType', 'industry', 'country', 'workspace', 'yearlyRevenues', 'mapData', 'addresses.region']);

        // Workspace scope
        if ($query->workspaceId) {
            $eloquentQuery->where('workspace_id', $query->workspaceId);
        }

        // Enforce Country Filter
        if ($query->countryId) {
            $eloquentQuery->where('country_id', $query->countryId);
        }

        // Search filter
        if ($query->search) {
            $eloquentQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query->search}%")
                    ->orWhere('company', 'like', "%{$query->search}%")
                    ->orWhere('email', 'like', "%{$query->search}%");
            });
        }

        // Customer type filter
        if ($query->customerTypeId) {
            $eloquentQuery->where('customer_type_id', $query->customerTypeId);
        }

        // Industry filter
        if ($query->industryId) {
            $eloquentQuery->where('industry_id', $query->industryId);
        }

        // Status filter
        if ($query->status) {
            $eloquentQuery->where('status', $query->status);
        }

        // Map color filter
        if ($query->mapColor && $query->mapColor !== 'all') {
            $eloquentQuery->whereHas('mapData', function ($q) use ($query) {
                $q->whereJsonContains('cached_colors', $query->mapColor);
            });
        }

        // Region filter - only show customers with the selected region
        if ($query->regionId) {
            $eloquentQuery->whereHas('regions', function ($q) use ($query) {
                $q->where('regions.id', $query->regionId);
            });
        }

        // Trashed filter
        if ($query->trashed === 'only') {
            $eloquentQuery->onlyTrashed();
        } elseif ($query->trashed === 'with') {
            $eloquentQuery->withTrashed();
        }

        // Restrict to User (Assignment or Territory)
        if ($query->restrictToUserId) {
            $user = User::find($query->restrictToUserId);
            if ($user) {
                $territoryIds = $user->territories()->pluck('regions.id');

                $eloquentQuery->where(function ($q) use ($user, $territoryIds) {
                    $q->whereHas('assignment', function ($sq) use ($user) {
                        $sq->where('assigned_user_id', $user->id);
                    })
                        ->orWhereHas('regions', function ($rq) use ($territoryIds) {
                            $rq->whereIn('regions.id', $territoryIds);
                        });
                });
            }
        }

        // Sorting
        $eloquentQuery->orderBy($query->sortField, $query->sortDirection);

        return $eloquentQuery->paginate($query->perPage, ['*'], 'page', $query->page);
    }

    public function getStatistics(int $workspaceId, ?int $countryId = null, ?int $restrictToUserId = null): array
    {
        $statsBaseQuery = Customer::query()
            ->where('workspace_id', $workspaceId);

        if ($restrictToUserId) {
            $user = User::find($restrictToUserId);
            if ($user) {
                $territoryIds = $user->territories()->pluck('regions.id');

                $statsBaseQuery->where(function ($q) use ($user, $territoryIds) {
                    $q->whereHas('assignment', function ($sq) use ($user) {
                        $sq->where('assigned_user_id', $user->id);
                    })
                        ->orWhereHas('regions', function ($rq) use ($territoryIds) {
                            $rq->whereIn('regions.id', $territoryIds);
                        });
                });
            }
        }

        if ($countryId) {
            $statsBaseQuery->where('country_id', $countryId);
        }

        return [
            'total' => (clone $statsBaseQuery)->count(),
            'by_type' => (clone $statsBaseQuery)
                ->selectRaw('COALESCE(CAST(customer_type_id AS CHAR), "") as type_id, count(*) as count')
                ->groupBy('customer_type_id')
                ->pluck('count', 'type_id')
                ->toArray(),
            'by_industry' => (clone $statsBaseQuery)
                ->whereNotNull('industry_id')
                ->selectRaw('industry_id, count(*) as count')
                ->groupBy('industry_id')
                ->pluck('count', 'industry_id')
                ->toArray(),
            'by_country' => (clone $statsBaseQuery)
                ->whereNotNull('country_id')
                ->selectRaw('country_id, count(*) as count')
                ->groupBy('country_id')
                ->pluck('count', 'country_id')
                ->toArray(),
        ];
    }

    public function save(Customer $customer): void
    {
        $customer->save();
    }

    public function delete(Customer $customer): void
    {
        $customer->delete();
    }

    public function findWithTrashed(int $id): ?Customer
    {
        return Customer::withTrashed()->find($id);
    }

    public function restore(Customer $customer): void
    {
        $customer->restore();
    }

    public function all(): Collection
    {
        return Customer::with(['customerType', 'industry', 'country', 'addresses', 'preference'])->get();
    }
}
