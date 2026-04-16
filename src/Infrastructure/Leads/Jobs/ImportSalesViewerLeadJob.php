<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Src\Application\Leads\Commands\ImportSalesViewerLead\ImportSalesViewerLeadCommand;
use Src\Application\Leads\Commands\ImportSalesViewerLead\ImportSalesViewerLeadHandler;
use Src\Domain\Leads\Entities\ImportLog;
use Src\Domain\Leads\Enums\ImportLogStatus;

/**
 * Queue job for importing a single SalesViewer lead.
 * Processes one session at a time to avoid timeout issues.
 */
final class ImportSalesViewerLeadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying.
     */
    public int $backoff = 10;

    /**
     * Create a new job instance.
     *
     * @param  array<string, mixed>  $sessionData  Raw session data
     * @param  string|null  $batchId  Batch ID for tracking
     * @param  int|null  $importLogId  ID of the ImportLog entry
     */
    public function __construct(
        public readonly array $sessionData,
        public readonly ?string $batchId = null,
        public readonly ?int $importLogId = null,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(ImportSalesViewerLeadHandler $handler): void
    {
        try {
            $command = new ImportSalesViewerLeadCommand(
                sessionData: $this->sessionData,
                batchId: $this->batchId,
            );

            $handler->handle($command);

            if ($this->importLogId) {
                // Increment processed items
                ImportLog::where('id', $this->importLogId)->increment('processed_items');
                $this->checkCompletion();
            }
        } catch (\Throwable $e) {
            if ($this->importLogId) {
                ImportLog::where('id', $this->importLogId)->increment('errors');
                $this->checkCompletion();
            }

            Log::error('SalesViewer import job failed', [
                'session_guid' => $this->sessionData['guid'] ?? $this->sessionData['sessionGuid'] ?? 'unknown',
                'batch_id' => $this->batchId,
                'error' => $e->getMessage(),
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e; // Re-throw to trigger retry
        }
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SalesViewer import job failed definitively', [
            'session_guid' => $this->sessionData['guid'] ?? $this->sessionData['sessionGuid'] ?? 'unknown',
            'batch_id' => $this->batchId,
            'error' => $exception->getMessage(),
        ]);
    }

    private function checkCompletion(): void
    {
        if (! $this->importLogId) {
            return;
        }

        $log = ImportLog::find($this->importLogId);

        if (! $log || $log->status === ImportLogStatus::COMPLETED) {
            return;
        }

        // Only mark as completed if ALL items have been processed (success + errors)
        // and the status is either 'running' or 'queued'
        if (
            in_array($log->status, [ImportLogStatus::RUNNING, ImportLogStatus::QUEUED], true)
            && $log->total_items > 0
            && ($log->processed_items + $log->errors) >= $log->total_items
        ) {
            $log->update([
                'status' => ImportLogStatus::COMPLETED,
                'completed_at' => now(),
            ]);

            Log::info('SalesViewer import completed', [
                'import_log_id' => $this->importLogId,
                'processed' => $log->processed_items,
                'errors' => $log->errors,
                'total' => $log->total_items,
            ]);
        }
    }
}
