<?php

namespace Tests\Feature\Leads;

use Illuminate\Support\Facades\Queue;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Src\Application\Leads\Commands\ImportSalesViewerLead\ImportSalesViewerLeadHandler;
use Src\Domain\Leads\Entities\ImportLog;
use Src\Domain\Leads\Enums\ImportLogStatus;
use Src\Infrastructure\Leads\Adapters\SalesViewerAdapter;
use Src\Infrastructure\Leads\Jobs\FetchAndImportSalesViewerSessionsJob;
use Src\Infrastructure\Leads\Jobs\ImportSalesViewerLeadJob;
use Tests\TestCase;

class SalesViewerImportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Ensure we start with a clean slate for import logs
        ImportLog::truncate();
    }

    #[Test]
    public function it_creates_import_log_and_dispatches_child_jobs_when_fetching_sessions()
    {
        Queue::fake();

        // 1. Mock the Adapter to return some dummy sessions
        $adapter = Mockery::mock(SalesViewerAdapter::class);
        $adapter->shouldReceive('fetchSessions')
            ->once()
            ->andReturn([
                'total' => 2,
                'sessions' => [
                    ['guid' => 'session-1', 'data' => 'test1'],
                    ['guid' => 'session-2', 'data' => 'test2'],
                ],
            ]);

        // 2. Dispatch the parent job
        $job = new FetchAndImportSalesViewerSessionsJob(['days' => 7], 'batch-123');
        $job->handle($adapter);

        // 3. Assert ImportLog is created and in 'queued' state
        $this->assertDatabaseHas('import_logs', [
            'type' => 'salesviewer',
            'status' => ImportLogStatus::QUEUED->value, // It transitions running -> queued after fetching
            'total_items' => 2,
            'processed_items' => 0,
        ]);

        $log = ImportLog::first();
        $this->assertEquals('SalesViewer Import (2 Sessions)', $log->title);

        // 4. Assert child jobs were pushed
        Queue::assertPushed(ImportSalesViewerLeadJob::class, 2);
        Queue::assertPushed(ImportSalesViewerLeadJob::class, function ($job) use ($log) {
            return $job->importLogId === $log->id && $job->batchId === 'batch-123';
        });
    }

    #[Test]
    public function it_updates_progress_and_marks_completed_when_all_leads_processed()
    {
        // 1. Setup existing log in 'queued' state
        $log = ImportLog::create([
            'title' => 'Test Import',
            'type' => 'salesviewer',
            'status' => ImportLogStatus::QUEUED,
            'total_items' => 2,
            'processed_items' => 0,
            'metadata' => ['batch_id' => 'batch-123'],
        ]);

        // 2. Mock the Handler for the child job (we don't need to test the handler logic here, just the job side effects)
        $handler = Mockery::mock(ImportSalesViewerLeadHandler::class);
        $handler->shouldReceive('handle')->twice(); // For 2 jobs

        // 3. Run first job
        $job1 = new ImportSalesViewerLeadJob(['guid' => 's1'], 'batch-123', $log->id);
        $job1->handle($handler);

        // Assert progress updated but NOT completed
        $log->refresh();
        $this->assertEquals(1, $log->processed_items);
        $this->assertEquals(ImportLogStatus::QUEUED, $log->status);
        $this->assertNull($log->completed_at);

        // 4. Run second job (last one)
        $job2 = new ImportSalesViewerLeadJob(['guid' => 's2'], 'batch-123', $log->id);
        $job2->handle($handler);

        // Assert completed
        $log->refresh();
        $this->assertEquals(2, $log->processed_items);
        $this->assertEquals(ImportLogStatus::COMPLETED, $log->status);
        $this->assertNotNull($log->completed_at);
    }

    #[Test]
    public function it_handles_failures_and_still_completes_if_all_processed()
    {
        // 1. Setup
        $log = ImportLog::create([
            'type' => 'salesviewer',
            'status' => ImportLogStatus::QUEUED,
            'total_items' => 2,
            'processed_items' => 0,
            'errors' => 0,
        ]);

        $handler = Mockery::mock(ImportSalesViewerLeadHandler::class);

        // First job succeeds
        $handler->shouldReceive('handle')->once();

        // Second job fails
        $handler->shouldReceive('handle')
            ->once()
            ->andThrow(new \Exception('Something went wrong'));

        // Run Job 1 (Success)
        $job1 = new ImportSalesViewerLeadJob(['id' => 1], 'b1', $log->id);
        $job1->handle($handler);

        $log->refresh();
        $this->assertEquals(1, $log->processed_items);

        // Run Job 2 (Failure)
        $job2 = new ImportSalesViewerLeadJob(['id' => 2], 'b1', $log->id);

        try {
            $job2->handle($handler);
        } catch (\Exception $e) {
            // Expected
        }

        $log->refresh();
        // Check errors incremented
        $this->assertEquals(1, $log->errors);

        // Processed items is ONLY incremented on success in the current implementation
        // So processed(1) + errors(1) = 2 (total).
        // The checkCompletion logic uses ($processed + $errors) >= $total

        $this->assertEquals(ImportLogStatus::COMPLETED, $log->status);
    }

    #[Test]
    public function it_updates_log_to_failed_if_fetching_sessions_crashes()
    {
        Queue::fake();

        $adapter = Mockery::mock(SalesViewerAdapter::class);
        $adapter->shouldReceive('fetchSessions')
            ->andThrow(new \Exception('API Error'));

        $job = new FetchAndImportSalesViewerSessionsJob([], 'batch-fail');

        try {
            $job->handle($adapter);
        } catch (\Exception $e) {
            // Expected
        }

        $this->assertDatabaseHas('import_logs', [
            'type' => 'salesviewer',
            'status' => ImportLogStatus::FAILED->value,
            'metadata->batch_id' => 'batch-fail',
        ]);

        $log = ImportLog::where('metadata->batch_id', 'batch-fail')->first();
        $this->assertStringContainsString('API Error', json_encode($log->metadata));
    }
}
