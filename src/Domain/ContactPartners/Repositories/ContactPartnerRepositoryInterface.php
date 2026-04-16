<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;
use Src\Domain\Shared\ValueObjects\PaginationResult;
use Src\Domain\Shared\ValueObjects\WorkspaceId;

/**
 * ContactPartner repository interface.
 *
 * Defines the persistence operations for contact partner aggregates.
 * Implementation is in the Infrastructure layer.
 */
interface ContactPartnerRepositoryInterface
{
    // ─────────────────────────────────────────────────────────────────────────────
    // QUERIES
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Find a contact partner by their ID.
     */
    public function findById(ContactPartnerId $id): ?ContactPartner;

    /**
     * Find contact partners by workspace.
     *
     * @return Collection<ContactPartner>
     */
    public function findByWorkspace(WorkspaceId $workspaceId): Collection;

    /**
     * Find contact partners by their IDs.
     *
     * @param  array<int>  $ids
     * @return Collection<ContactPartner>
     */
    public function findByIds(array $ids): Collection;

    /**
     * Search contact partners by name within a workspace.
     *
     * @return Collection<ContactPartner>
     */
    public function searchByName(WorkspaceId $workspaceId, string $query): Collection;

    /**
     * Get paginated list of contact partners for a workspace.
     */
    public function findByWorkspacePaginated(
        WorkspaceId $workspaceId,
        ?string $search = null,
        int $page = 1,
        int $perPage = 25,
        ?string $sortBy = null,
        ?string $sortDirection = null
    ): PaginationResult;

    // ─────────────────────────────────────────────────────────────────────────────
    // PERSISTENCE
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Save a contact partner (create or update).
     */
    public function save(ContactPartner $contactPartner): void;

    /**
     * Delete a contact partner by ID.
     */
    public function delete(ContactPartnerId $id): void;
}
