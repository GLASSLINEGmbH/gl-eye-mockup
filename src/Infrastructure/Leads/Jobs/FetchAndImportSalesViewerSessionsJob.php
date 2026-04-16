<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Src\Domain\Leads\Enums\ImportLogStatus;
use Src\Infrastructure\Leads\Adapters\SalesViewerAdapter;

final class FetchAndImportSalesViewerSessionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300; // 5 minutes to fetch and queue

    public function __construct(
        public readonly array $params = [],
        public readonly ?string $batchId = null,
    ) {}

    public function handle(SalesViewerAdapter $adapter): void
    {
        $batchId = $this->batchId ?? Str::uuid()->toString();
        $page = $this->params['page'] ?? 1;
        $pageSize = $this->params['pageSize'] ?? 1000;
        $totalFetched = 0;
        $totalPages = 0;

        // Create or Retrieve Import Log to allow retries without duplication
        $log = \Src\Domain\Leads\Entities\ImportLog::where('metadata->batch_id', $batchId)->first();

        if (! $log) {
            $log = \Src\Domain\Leads\Entities\ImportLog::create([
                'title' => 'SalesViewer Import',
                'status' => ImportLogStatus::RUNNING,
                'type' => 'salesviewer',
                'started_at' => now(),
                'metadata' => array_merge($this->params, ['batch_id' => $batchId]),
            ]);
        } else {
            // If retrying, ensure status is running
            $log->update(['status' => ImportLogStatus::RUNNING]);
            Log::info('Resuming SalesViewer fetch job', ['batch_id' => $batchId]);
        }

        Log::info('Starting SalesViewer fetch job', ['batch_id' => $batchId, 'params' => $this->params]);

        try {
            do {
                $currentParams = array_merge($this->params, [
                    'page' => $page,
                    'pageSize' => $pageSize,
                ]);

                Log::info("Fetching page {$page}...", ['batch_id' => $batchId]);

                $response = $adapter->fetchSessions($currentParams);
                $sessions = $response['sessions'] ?? [];
                $count = count($sessions);
                $totalAvailable = $response['total'] ?? null; // Assuming API returns total

                // Update total items estimate if available
                if ($totalAvailable) {
                    $log->update(['total_items' => $totalAvailable]);
                }

                if ($count === 0) {
                    break;
                }

                $totalFetched += $count;
                $totalPages++;

                foreach ($sessions as $session) {
                    ImportSalesViewerLeadJob::dispatch(
                        sessionData: $session,
                        batchId: $batchId,
                        importLogId: $log->id
                    );
                }

                // Don't update processed_items here, child jobs will do it
                // $log->update(['processed_items' => $totalFetched]);

                Log::info("Queued {$count} jobs from page {$page}. Total fetched: {$totalFetched}", ['batch_id' => $batchId]);

                $page++;

                // If we got fewer items than requested, we've reached the last page
            } while ($count >= $pageSize);

            // If we fetched everything and dispatched jobs, we can mark as completed?
            // Actually, the individual jobs are still running.
            // Ideally we'd use Batches to mark completion, but for now let's just mark "fetched" or "running".
            // Since we don't have batch callbacks easily here without refactoring to Laravel Batches,
            // we will leave it as 'running' or 'completed' if we consider "fetching" as the main task.
            // BETTER: Let's assume this job is the "Master" and it delegates.
            // For true progress, we need to track individual job completions.
            // For now, let's just log that fetching is done. The individual import jobs will update processed_items?
            // Actually, I updated processed_items above with $totalFetched.

            // Let's mark as completed here for the *fetching* phase.
            // Real completion would require checking all child jobs.
            // Given user wants roughly "process", let's update processed_items in the child job for accuracy?
            // I'll update processed_items in the child job instead for granular updates.
            // So reset processed_items to 0 here for the child jobs to increment??
            // No, let's keep it simple: processed_items = imported items.
            // So I should NOT update processed_items here.

            // Correction: remove $log->update(['processed_items' => ...]) logic from here if child jobs do it.
            // BUT: updating DB on every child job (1000s) is heavy.
            // Compromise: Update here for "fetched" items, and user sees "Processed: X" meaning fetched & queued.
            // Then when this job finishes, mark as completed?
            // If the queue is fast, it's fine. If queue is slow, user sees "Completed" but jobs are still running.
            // TO FIX: I will pass $log->id to child jobs. Child jobs will increment 'processed_items'.
            // I will NOT mark status as 'completed' here. I will leave it 'running'.
            // But who marks it completed?
            // Without Laravel Batches, it's hard to know when ALL are done.
            // Fallback: This job marks 'completed' after loop. User accepts "Completed" = "Successfully Queued".

            // Update the log with total items and mark as 'queued' (an intermediate state)
            // The status will change to 'completed' when all child jobs finish
            if ($totalFetched === 0) {
                // No sessions to process - mark as completed immediately
                $log->update([
                    'status' => ImportLogStatus::COMPLETED,
                    'total_items' => 0,
                    'processed_items' => 0,
                    'completed_at' => now(),
                    'title' => 'SalesViewer Import (Keine neuen Sessions)',
                ]);
            } else {
                $log->update([
                    'status' => ImportLogStatus::QUEUED, // Changed from 'running' - jobs are dispatched but processing
                    'total_items' => $totalFetched,
                    'title' => "SalesViewer Import ($totalFetched Sessions)",
                ]);
            }

            Log::info("SalesViewer fetch completed and queued. Total sessions to process: {$totalFetched}. Pages: {$totalPages}", ['batch_id' => $batchId]);

        } catch (\Throwable $e) {
            $log->update([
                'status' => ImportLogStatus::FAILED,
                'errors' => $log->errors + 1,
                'completed_at' => now(),
                'metadata' => array_merge($log->metadata ?? [], ['error' => $e->getMessage()]),
            ]);

            Log::error('Failed to fetch/queue SalesViewer sessions', [
                'batch_id' => $batchId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
