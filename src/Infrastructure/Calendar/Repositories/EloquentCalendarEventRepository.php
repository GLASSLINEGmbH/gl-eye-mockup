<?php

declare(strict_types=1);

namespace Src\Infrastructure\Calendar\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Repositories\CalendarEventRepositoryInterface;
use Src\Domain\Users\Entities\User;

class EloquentCalendarEventRepository implements CalendarEventRepositoryInterface
{
    public function findById(int $id): ?CalendarEvent
    {
        return CalendarEvent::with(['participants', 'creator'])->find($id);
    }

    public function getForUser(User $user, array $filters = []): Collection
    {
        $query = CalendarEvent::query()
            ->with(['participants', 'creator'])
            ->forUser($user);

        $this->applyFilters($query, $filters);

        return $query->orderBy('starts_at', 'asc')->get();
    }

    public function paginateForUser(User $user, array $filters = [], int $perPage = 50): LengthAwarePaginator
    {
        $query = CalendarEvent::query()
            ->with(['participants', 'creator'])
            ->forUser($user);

        $this->applyFilters($query, $filters);

        return $query->orderBy('starts_at', 'asc')->paginate($perPage);
    }

    public function getInDateRange(User $user, string $startDate, string $endDate): Collection
    {
        return CalendarEvent::query()
            ->with(['participants', 'creator'])
            ->forUser($user)
            ->inDateRange($startDate, $endDate)
            ->orderBy('starts_at', 'asc')
            ->get();
    }

    public function getUpcoming(User $user, int $limit = 10): Collection
    {
        return CalendarEvent::query()
            ->with(['participants', 'creator'])
            ->forUser($user)
            ->upcoming()
            ->limit($limit)
            ->get();
    }

    public function findBySource(string $sourceType, int $sourceId): ?CalendarEvent
    {
        return CalendarEvent::query()
            ->where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->first();
    }

    public function save(CalendarEvent $event): void
    {
        $event->save();
    }

    public function delete(CalendarEvent $event): void
    {
        $event->delete();
    }

    public function getForGantt(User $user, string $startDate, string $endDate): Collection
    {
        return CalendarEvent::query()
            ->with([
                'creator:id,name,last_name,avatar',
                'userParticipants.participant:id,name,last_name,avatar',
            ])
            ->forUser($user)
            ->inDateRange($startDate, $endDate)
            ->orderBy('starts_at', 'asc')
            ->get();
    }

    private function applyFilters($query, array $filters): void
    {
        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->inDateRange($filters['start_date'], $filters['end_date']);
        }

        if (isset($filters['event_type'])) {
            $query->where('event_type', $filters['event_type']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['source_type'])) {
            $query->where('source_type', $filters['source_type']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('description', 'like', '%'.$filters['search'].'%')
                    ->orWhere('location', 'like', '%'.$filters['search'].'%');
            });
        }
    }
}
