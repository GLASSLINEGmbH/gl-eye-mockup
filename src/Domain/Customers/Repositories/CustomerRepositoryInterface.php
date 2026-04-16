<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Domain\Customers\Entities\Customer;

interface CustomerRepositoryInterface
{
    public function findById(int $id): ?Customer;

    public function findByEmail(string $email): ?Customer;

    public function findByWorkspace(int $workspaceId): Collection;

    public function searchByWorkspace(int $workspaceId, ?string $searchQuery = null, ?int $limit = null): Collection;

    public function getSuggestedByWorkspace(int $workspaceId, int $limit = 5): Collection;

    public function paginateWithFilters(ListCustomersQuery $query): LengthAwarePaginator;

    public function getStatistics(int $workspaceId, ?int $countryId = null, ?int $restrictToUserId = null): array;

    public function save(Customer $customer): void;

    public function delete(Customer $customer): void;

    public function findWithTrashed(int $id): ?Customer;

    public function restore(Customer $customer): void;

    public function all(): Collection;
}
