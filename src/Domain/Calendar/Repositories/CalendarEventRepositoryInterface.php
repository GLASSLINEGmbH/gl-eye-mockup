<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Users\Entities\User;

interface CalendarEventRepositoryInterface
{
    /**
     * Find event by ID.
     */
    public function findById(int $id): ?CalendarEvent;

    /**
     * Get events for a user (filtered by visibility).
     */
    public function getForUser(User $user, array $filters = []): Collection;

    /**
     * Get paginated events for a user.
     */
    public function paginateForUser(User $user, array $filters = [], int $perPage = 50): LengthAwarePaginator;

    /**
     * Get events in a date range.
     */
    public function getInDateRange(User $user, string $startDate, string $endDate): Collection;

    /**
     * Get upcoming events for user.
     */
    public function getUpcoming(User $user, int $limit = 10): Collection;

    /**
     * Find event by source (e.g., map_visit).
     */
    public function findBySource(string $sourceType, int $sourceId): ?CalendarEvent;

    /**
     * Save event.
     */
    public function save(CalendarEvent $event): void;

    /**
     * Delete event.
     */
    public function delete(CalendarEvent $event): void;

    /**
     * Get events for Gantt view with user participants eager loaded.
     */
    public function getForGantt(User $user, string $startDate, string $endDate): Collection;
}
