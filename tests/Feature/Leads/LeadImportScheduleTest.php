<?php

namespace Tests\Feature\Leads;

use Illuminate\Console\Scheduling\Schedule;
use Src\Infrastructure\Leads\Jobs\FetchAndImportSalesViewerSessionsJob;
use Tests\TestCase;

class LeadImportScheduleTest extends TestCase
{
    /**
     * Test that FetchAndImportSalesViewerSessionsJob is scheduled daily at 00:00.
     */
    public function test_lead_import_job_is_scheduled_daily_at_midnight(): void
    {
        $schedule = app(Schedule::class);

        $scheduledJobs = collect($schedule->events())->filter(function ($event) {
            return str_contains($event->description, 'FetchAndImportSalesViewerSessionsJob')
                || str_contains($event->command ?? '', 'FetchAndImportSalesViewerSessionsJob');
        });

        $this->assertNotEmpty($scheduledJobs, 'FetchAndImportSalesViewerSessionsJob should be scheduled');

        $job = $scheduledJobs->first();
        $this->assertEquals('0 0 * * *', $job->expression, 'Job should run daily at 00:00');
    }
}
