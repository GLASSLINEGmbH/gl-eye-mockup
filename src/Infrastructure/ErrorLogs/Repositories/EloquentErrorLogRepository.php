<?php

declare(strict_types=1);

namespace Src\Infrastructure\ErrorLogs\Repositories;

use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;
use Src\Domain\ErrorLogs\Repositories\ErrorLogRepositoryInterface;

/**
 * Eloquent implementation of ErrorLogRepositoryInterface.
 */
final class EloquentErrorLogRepository implements ErrorLogRepositoryInterface
{
    /**
     * {@inheritDoc}
     */
    public function create(array $data): ErrorLog
    {
        return ErrorLog::create($data);
    }

    /**
     * {@inheritDoc}
     */
    public function findById(int $id): ?ErrorLog
    {
        return ErrorLog::find($id); // Eager loading removed for debug
    }

    /**
     * {@inheritDoc}
     */
    public function findByFingerprint(string $fingerprint): ?ErrorLog
    {
        return ErrorLog::where('fingerprint', $fingerprint)->first();
    }

    /**
     * {@inheritDoc}
     */
    public function getFiltered(array $filters = []): LengthAwarePaginator
    {
        $query = ErrorLog::query()->with(['user']);

        // Filter by severity
        if (! empty($filters['severity'])) {
            $severity = $filters['severity'];
            if (is_array($severity)) {
                $query->whereIn('severity', $severity);
            } else {
                $query->where('severity', $severity);
            }
        }

        // Filter by status
        if (! empty($filters['status'])) {
            $status = $filters['status'];
            if (is_array($status)) {
                $query->whereIn('status', $status);
            } else {
                $query->where('status', $status);
            }
        }

        // Filter by user
        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Search
        if (! empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Date range
        if (! empty($filters['date_from']) || ! empty($filters['date_to'])) {
            $query->dateRange(
                $filters['date_from'] ?? null,
                $filters['date_to'] ?? null
            );
        }

        // Sorting
        $sortBy = $filters['sort_by'] ?? 'last_occurrence_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $filters['per_page'] ?? 25;

        return $query->paginate($perPage);
    }

    /**
     * {@inheritDoc}
     */
    public function updateStatus(int $id, ErrorLogStatus $status, ?int $resolvedBy = null, ?string $notes = null): bool
    {
        $errorLog = $this->findById($id);

        if (! $errorLog) {
            return false;
        }

        $errorLog->status = $status;

        if ($status->isClosed() && $resolvedBy) {
            // Verify user exists to prevent FK violation
            if (! \Src\Domain\Users\Entities\User::where('id', $resolvedBy)->exists()) {
                $resolvedBy = null;
            }
            $errorLog->resolved_by = $resolvedBy;
            $errorLog->resolved_at = now();
        }

        if ($notes !== null) {
            $errorLog->notes = $notes;
        }

        return $errorLog->save();
    }

    /**
     * {@inheritDoc}
     */
    public function getStatistics(?Carbon $from = null, ?Carbon $to = null): array
    {
        $query = ErrorLog::query();

        if ($from) {
            $query->where('created_at', '>=', $from);
        }
        if ($to) {
            $query->where('created_at', '<=', $to);
        }

        $total = $query->count();

        // By severity
        $bySeverity = ErrorLog::query()
            ->when($from, fn ($q) => $q->where('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('created_at', '<=', $to))
            ->select('severity', DB::raw('COUNT(*) as count'))
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        // By status
        $byStatus = ErrorLog::query()
            ->when($from, fn ($q) => $q->where('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('created_at', '<=', $to))
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Time-based counts
        $today = ErrorLog::whereDate('created_at', today())->count();
        $thisWeek = ErrorLog::where('created_at', '>=', now()->startOfWeek())->count();
        $thisMonth = ErrorLog::where('created_at', '>=', now()->startOfMonth())->count();

        // Resolution rate
        $resolved = ($byStatus[ErrorLogStatus::Resolved->value] ?? 0) + ($byStatus[ErrorLogStatus::Ignored->value] ?? 0);
        $resolutionRate = $total > 0 ? round(($resolved / $total) * 100, 2) : 0;

        // Top recurring errors
        $topRecurring = ErrorLog::query()
            ->when($from, fn ($q) => $q->where('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('created_at', '<=', $to))
            ->orderByDesc('occurrences')
            ->limit(5)
            ->get(['id', 'message', 'occurrences', 'severity'])
            ->map(fn ($e) => [
                'id' => $e->id,
                'message' => \Illuminate\Support\Str::limit($e->message, 80),
                'occurrences' => $e->occurrences,
                'severity' => $e->severity->value,
            ])
            ->toArray();

        // Errors by hour (last 24 hours)
        $byHour = ErrorLog::query()
            ->where('created_at', '>=', now()->subHours(24))
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('count', 'hour')
            ->toArray();

        // Open count
        $openCount = ErrorLog::open()->count();

        // Critical count (today)
        $criticalCount = ErrorLog::whereDate('created_at', today())
            ->whereIn('severity', [
                ErrorLogSeverity::Emergency->value,
                ErrorLogSeverity::Alert->value,
                ErrorLogSeverity::Critical->value,
            ])
            ->count();

        return [
            'total' => $total,
            'by_severity' => $bySeverity,
            'by_status' => $byStatus,
            'today' => $today,
            'this_week' => $thisWeek,
            'this_month' => $thisMonth,
            'resolution_rate' => $resolutionRate,
            'top_recurring' => $topRecurring,
            'by_hour' => $byHour,
            'open_count' => $openCount,
            'critical_count' => $criticalCount,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function deleteInDateRange(Carbon $from, Carbon $to): int
    {
        return ErrorLog::where('created_at', '>=', $from)
            ->where('created_at', '<=', $to)
            ->delete();
    }

    /**
     * {@inheritDoc}
     */
    public function countBySeverity(): array
    {
        return ErrorLog::select('severity', DB::raw('COUNT(*) as count'))
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();
    }

    /**
     * {@inheritDoc}
     */
    public function getRecent(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return ErrorLog::with(['user'])
            ->where('created_at', '>=', now()->subHours(24))
            ->orderByDesc('last_occurrence_at')
            ->limit($limit)
            ->get();
    }
}
