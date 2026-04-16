<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Leads\Entities\Lead;

interface LeadsRepositoryInterface
{
    public function findById(int $id): ?Lead;

    public function findByEmail(string $email): ?Lead;

    public function findByWorkspace(int $workspaceId): Collection;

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
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    public function getRecentByWorkspace(int $workspaceId, int $limit = 5): Collection;

    public function save(Lead $lead): void;

    public function delete(Lead $lead): void;

    public function all(): Collection;
}
