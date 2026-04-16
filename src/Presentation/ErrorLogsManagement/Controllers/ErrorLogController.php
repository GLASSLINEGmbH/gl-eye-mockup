<?php

declare(strict_types=1);

namespace Src\Presentation\ErrorLogsManagement\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Src\Application\ErrorLogs\Data\ErrorLogStatisticsData;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;
use Src\Domain\ErrorLogs\Repositories\ErrorLogRepositoryInterface;
use Src\Presentation\ErrorLogsManagement\Requests\PurgeErrorLogsRequest;
use Src\Presentation\ErrorLogsManagement\Requests\UpdateErrorStatusRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller for error log management (admin only).
 */
class ErrorLogController
{
    public function __construct(
        private readonly ErrorLogRepositoryInterface $repository,
    ) {}

    /**
     * Display the error logs dashboard.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', ErrorLog::class);

        $filters = [
            'severity' => $request->input('severity'),
            'status' => $request->input('status'),
            'user_id' => $request->input('user_id'),
            'search' => $request->input('search'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'sort_by' => $request->input('sort_by', 'last_occurrence_at'),
            'sort_order' => $request->input('sort_order', 'desc'),
            'per_page' => $request->input('per_page', 25),
        ];

        $errorLogs = $this->repository->getFiltered($filters);
        $statistics = $this->repository->getStatistics();

        return Inertia::render('ErrorLogs/Index', [
            'errorLogs' => \Src\Presentation\ErrorLogsManagement\Resources\ErrorLogResource::collection($errorLogs),
            'statistics' => new ErrorLogStatisticsData(
                total: $statistics['total'],
                bySeverity: $statistics['by_severity'],
                byStatus: $statistics['by_status'],
                today: $statistics['today'],
                thisWeek: $statistics['this_week'],
                thisMonth: $statistics['this_month'],
                resolutionRate: $statistics['resolution_rate'],
                topRecurring: $statistics['top_recurring'],
                byHour: $statistics['by_hour'],
                openCount: $statistics['open_count'],
                criticalCount: $statistics['critical_count'],
            ),
            'filters' => array_filter($filters),
            'severityOptions' => collect(ErrorLogSeverity::cases())->map(fn ($s) => [
                'value' => $s->value,
                'label' => ucfirst($s->value),
                'color' => $s->color(),
            ]),
            'statusOptions' => collect(ErrorLogStatus::cases())->map(fn ($s) => [
                'value' => $s->value,
                'label' => $s->label(),
                'color' => $s->color(),
            ]),
        ]);
    }

    /**
     * Display a specific error log.
     */
    public function show(int $id): Response
    {
        $errorLog = $this->repository->findById($id);

        if (! $errorLog) {
            abort(404);
        }

        $this->authorize('view', $errorLog);

        return Inertia::render('ErrorLogs/Show', [
            'errorLog' => new \Src\Presentation\ErrorLogsManagement\Resources\ErrorLogResource($errorLog),
            'statusOptions' => collect(ErrorLogStatus::cases())->map(fn ($s) => [
                'value' => $s->value,
                'label' => $s->label(),
                'color' => $s->color(),
            ]),
        ]);
    }

    /**
     * Update the status of an error log.
     */
    public function updateStatus(UpdateErrorStatusRequest $request, int $id)
    {
        $errorLog = $this->repository->findById($id);

        if (! $errorLog) {
            abort(404);
        }

        $this->authorize('update', $errorLog);

        $status = ErrorLogStatus::from($request->input('status'));
        $notes = $request->input('notes');

        $this->repository->updateStatus(
            $id,
            $status,
            $status->isClosed() ? auth()->id() : null,
            $notes
        );

        return back()->with('success', 'Error status updated successfully.');
    }

    /**
     * Get statistics data (for AJAX refresh).
     */
    public function statistics(Request $request)
    {
        $this->authorize('viewAny', ErrorLog::class);

        $statistics = $this->repository->getStatistics(
            $request->input('date_from') ? \Carbon\Carbon::parse($request->input('date_from')) : null,
            $request->input('date_to') ? \Carbon\Carbon::parse($request->input('date_to')) : null,
        );

        return response()->json(new ErrorLogStatisticsData(
            total: $statistics['total'],
            bySeverity: $statistics['by_severity'],
            byStatus: $statistics['by_status'],
            today: $statistics['today'],
            thisWeek: $statistics['this_week'],
            thisMonth: $statistics['this_month'],
            resolutionRate: $statistics['resolution_rate'],
            topRecurring: $statistics['top_recurring'],
            byHour: $statistics['by_hour'],
            openCount: $statistics['open_count'],
            criticalCount: $statistics['critical_count'],
        ));
    }

    /**
     * Export error logs to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', ErrorLog::class);

        $filters = [
            'severity' => $request->input('severity'),
            'status' => $request->input('status'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'per_page' => 10000, // Export limit
        ];

        $errorLogs = $this->repository->getFiltered($filters);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="error_logs_'.date('Y-m-d_His').'.csv"',
        ];

        return response()->streamDownload(function () use ($errorLogs) {
            $handle = fopen('php://output', 'w');

            // Header row
            fputcsv($handle, [
                'ID',
                'Severity',
                'Status',
                'Message',
                'Exception Class',
                'File',
                'Line',
                'URL',
                'Method',
                'User',
                'IP Address',
                'Occurrences',
                'Last Occurrence',
                'Created At',
            ]);

            // Data rows
            foreach ($errorLogs as $log) {
                fputcsv($handle, [
                    $log->id,
                    $log->severity->value,
                    $log->status->value,
                    $log->message,
                    $log->exception_class,
                    $log->short_file,
                    $log->line,
                    $log->url,
                    $log->method,
                    $log->user?->full_name ?? 'Guest',
                    $log->ip_address,
                    $log->occurrences,
                    $log->last_occurrence_at->toDateTimeString(),
                    $log->created_at->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 'error_logs_'.date('Y-m-d_His').'.csv', $headers);
    }

    /**
     * Purge (delete) error logs within a date range.
     */
    public function purge(PurgeErrorLogsRequest $request)
    {
        $this->authorize('delete', ErrorLog::class);

        $from = \Carbon\Carbon::parse($request->input('date_from'))->startOfDay();
        $to = \Carbon\Carbon::parse($request->input('date_to'))->endOfDay();

        $deletedCount = $this->repository->deleteInDateRange($from, $to);

        return back()->with('success', "Successfully deleted {$deletedCount} error logs.");
    }

    /**
     * Authorize an action.
     */
    private function authorize(string $ability, $argument = null): void
    {
        if (! auth()->user()?->can($ability, $argument ?? ErrorLog::class)) {
            abort(403);
        }
    }
}
