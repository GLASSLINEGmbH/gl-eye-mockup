<?php

declare(strict_types=1);

namespace Src\Domain\Users\Repositories;

use Src\Domain\Shared\ValueObjects\DepartmentId;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\ValueObjects\UserEmail;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * User repository interface.
 *
 * Defines the persistence operations for user aggregates.
 * Implementation is in the Infrastructure layer.
 */
interface UserRepositoryInterface
{
    // ─────────────────────────────────────────────────────────────────────────────
    // QUERIES
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Find a user by their ID.
     */
    public function findById(UserId $id): ?User;

    /**
     * Find a user by their email address.
     */
    public function findByEmail(UserEmail $email): ?User;

    /**
     * Check if an email already exists (optionally excluding a specific user).
     */
    public function emailExists(UserEmail $email, ?UserId $excludingUserId = null): bool;

    /**
     * Get paginated list of users with optional filters.
     *
     * @param  array<string, mixed>  $filters
     * @return array{data: array<User>, total: int, perPage: int, currentPage: int, lastPage: int}
     */
    public function findPaginated(
        int $page = 1,
        int $perPage = 25,
        array $filters = [],
        ?string $sortBy = null,
        string $sortDirection = 'asc',
    ): array;

    /**
     * Search users by name or email.
     *
     * @return array<User>
     */
    public function search(string $query, int $limit = 50): array;

    /**
     * Count all users (optionally by status).
     */
    public function count(?string $status = null): int;

    // ─────────────────────────────────────────────────────────────────────────────
    // PERSISTENCE
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Save a user (create or update).
     */
    public function save(User $user): void;

    /**
     * Delete a user by ID.
     */
    public function delete(UserId $id): void;

    /**
     * Generate a new unique user ID.
     */
    public function nextIdentity(): UserId;

    // ─────────────────────────────────────────────────────────────────────────────
    // WORKSPACE ASSIGNMENTS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get workspace IDs assigned to a user.
     *
     * @return array<WorkspaceId>
     */
    public function getAssignedWorkspaces(UserId $userId): array;

    /**
     * Sync user's assigned workspaces.
     *
     * @param  array<WorkspaceId>  $workspaceIds
     */
    public function syncWorkspaces(UserId $userId, array $workspaceIds): void;

    /**
     * Update user's active workspace preference.
     */
    public function setActiveWorkspace(UserId $userId, ?WorkspaceId $workspaceId): void;

    // ─────────────────────────────────────────────────────────────────────────────
    // SALES REGIONS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get region IDs assigned to a sales user.
     *
     * @return array<int>
     */
    public function getSalesRegions(UserId $userId): array;

    /**
     * Sync user's assigned sales regions.
     *
     * @param  array<int>  $regionIds
     */
    public function syncSalesRegions(UserId $userId, array $regionIds): void;

    /**
     * Sync user's assigned sales countries.
     *
     * @param  array<int>  $countryIds
     */
    public function syncSalesCountries(UserId $userId, array $countryIds): void;

    // ─────────────────────────────────────────────────────────────────────────────
    // DEPARTMENT ASSIGNMENT
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Update user's department assignment.
     */
    public function setDepartment(UserId $userId, ?DepartmentId $departmentId): void;

    // ─────────────────────────────────────────────────────────────────────────────
    // LOOKUPS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get all available role names.
     *
     * @return array<string>
     */
    public function getAvailableRoles(): array;

    /**
     * Get all distinct positions used across users.
     *
     * @return array<string>
     */
    public function getAvailablePositions(): array;

    /**
     * Get user details (name, avatar, etc.) by user IDs.
     * Returns an array keyed by user ID (integer) with user detail arrays.
     *
     * @param  array<UserId>  $userIds
     * @return array<int, array{id: int, name: string, avatar: string|null}>
     */
    public function getUserDetailsByIds(array $userIds): array;

    /**
     * Get all users with sales-related roles.
     *
     * @return array<int, array{id: int, name: string}>
     */
    public function getSellers(): array;
}
