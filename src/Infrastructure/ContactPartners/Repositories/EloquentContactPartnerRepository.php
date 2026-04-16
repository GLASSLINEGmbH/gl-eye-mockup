<?php

declare(strict_types=1);

namespace Src\Infrastructure\ContactPartners\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;
use Src\Domain\Shared\ValueObjects\PaginationResult;
use Src\Domain\Shared\ValueObjects\WorkspaceId;

/**
 * Eloquent implementation of the ContactPartnerRepositoryInterface.
 *
 * Handles persistence of ContactPartner domain entities using Eloquent models.
 */
final class EloquentContactPartnerRepository implements ContactPartnerRepositoryInterface
{
    // ─────────────────────────────────────────────────────────────────────────────
    // QUERIES
    // ─────────────────────────────────────────────────────────────────────────────

    public function findById(ContactPartnerId $id): ?ContactPartner
    {
        return ContactPartner::query()
            ->with(['workspace', 'user'])
            ->find($id->value());
    }

    public function findByWorkspace(WorkspaceId $workspaceId): Collection
    {
        return ContactPartner::query()
            ->where('workspace_id', $workspaceId->value())
            ->orderBy('name')
            ->get();
    }

    public function findByIds(array $ids): Collection
    {
        if (empty($ids)) {
            return new Collection;
        }

        return ContactPartner::query()
            ->whereIn('id', $ids)
            ->get();
    }

    public function searchByName(WorkspaceId $workspaceId, string $query): Collection
    {
        return ContactPartner::query()
            ->where('workspace_id', $workspaceId->value())
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('title', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->get();
    }

    public function findByWorkspacePaginated(
        WorkspaceId $workspaceId,
        ?string $search = null,
        int $page = 1,
        int $perPage = 25,
        ?string $sortBy = null,
        ?string $sortDirection = null
    ): PaginationResult {
        $query = ContactPartner::query()
            ->where('workspace_id', $workspaceId->value())
            ->with(['workspace', 'user']);

        // Apply search filter
        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        $sortBy = $sortBy ?? 'name';
        $sortDirection = strtolower($sortDirection ?? 'asc') === 'desc' ? 'desc' : 'asc';

        match ($sortBy) {
            'title' => $query->orderBy('title', $sortDirection)->orderBy('name', $sortDirection),
            'email' => $query->orderBy('email', $sortDirection),
            'created_at' => $query->orderBy('created_at', $sortDirection),
            default => $query->orderBy('name', $sortDirection),
        };

        // Paginate
        $paginated = $query->paginate(perPage: $perPage, page: $page);

        return new PaginationResult(
            items: $paginated->items(),
            total: $paginated->total(),
            page: $paginated->currentPage(),
            perPage: $paginated->perPage(),
            totalPages: $paginated->lastPage(),
        );
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // PERSISTENCE
    // ─────────────────────────────────────────────────────────────────────────────

    public function save(ContactPartner $contactPartner): void
    {
        $contactPartner->save();
    }

    public function delete(ContactPartnerId $id): void
    {
        ContactPartner::query()->where('id', $id->value())->delete();
    }
}
