<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Application\Leads\Queries\ListLeadsQuery;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class ListLeadsHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(ListLeadsQuery $query): LengthAwarePaginator
    {
        // Ideally repository would accept a Criteria object or similar,
        // but for now we'll assume searchByWorkspace handles basic filtering
        // or we'd add a more complex 'filter' method to repository.
        // For clean architecture, the repository implementation usually builds the builder.

        // However, interface currently has specific methods.
        // Let's extend the repository interface definition later if needed for complex filtering.
        // For now, I'll rely on a 'search' method implementation.

        return $this->leadsRepository->search(
            $query->workspaceId,
            $query->search,
            $query->status,
            $query->assignedToUserId,
            $query->priority,
            $query->country,
            $query->state,
            $query->region,
            $query->dateFrom,
            $query->dateTo,
            $query->sort,
            $query->direction,
            $query->perPage,
            $query->showAllWorkspaces
        );
    }
}
