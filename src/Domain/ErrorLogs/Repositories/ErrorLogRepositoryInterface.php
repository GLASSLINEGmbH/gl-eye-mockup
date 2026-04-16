<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Repositories;

use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;

/**
 * Repository interface for ErrorLog operations.
 */
interface ErrorLogRepositoryInterface
{
    /**
     * Create a new error log entry.
     */
    public function create(array $data): ErrorLog;

    /**
     * Find an error log by ID.
     */
    public function findById(int $id): ?ErrorLog;

    /**
     * Find an error log by fingerprint.
     */
    public function findByFingerprint(string $fingerprint): ?ErrorLog;

    /**
     * Get filtered and paginated error logs.
     *
     * @param  array{
     *     severity?: array|string|null,
     *     status?: array|string|null,
     *     user_id?: int|null,
     *     search?: string|null,
     *     date_from?: Carbon|string|null,
     *     date_to?: Carbon|string|null,
     *     sort_by?: string,
     *     sort_order?: string,
     *     per_page?: int
     * }  $filters
     */
    public function getFiltered(array $filters = []): LengthAwarePaginator;

    /**
     * Update the status of an error log.
     */
    public function updateStatus(int $id, ErrorLogStatus $status, ?int $resolvedBy = null, ?string $notes = null): bool;

    /**
     * Get error statistics for a date range.
     *
     * @return array{
     *     total: int,
     *     by_severity: array<string, int>,
     *     by_status: array<string, int>,
     *     today: int,
     *     this_week: int,
     *     this_month: int,
     *     resolution_rate: float,
     *     top_recurring: array,
     *     by_hour: array
     * }
     */
    public function getStatistics(?Carbon $from = null, ?Carbon $to = null): array;

    /**
     * Delete error logs within a date range.
     *
     * @return int Number of deleted records
     */
    public function deleteInDateRange(Carbon $from, Carbon $to): int;

    /**
     * Get count of errors by severity for quick stats.
     *
     * @return array<string, int>
     */
    public function countBySeverity(): array;

    /**
     * Get recent error logs (last 24 hours).
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, ErrorLog>
     */
    public function getRecent(int $limit = 10): \Illuminate\Database\Eloquent\Collection;
}
