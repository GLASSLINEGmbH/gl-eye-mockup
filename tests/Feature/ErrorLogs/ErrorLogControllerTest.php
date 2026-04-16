<?php

namespace Tests\Feature\ErrorLogs;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class ErrorLogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles
        $this->seed(\Src\Domain\Authorization\Seeders\AuthorizationSeeder::class);

        // Create super admin and regular users
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(
            \Src\Domain\Authorization\Entities\Role::where('name', 'Super Admin')->first()
        );

        $this->regularUser = User::factory()->create();
    }

    public function test_admin_can_access_error_logs_index(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/error-logs');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('ErrorLogs/Index'));
    }

    public function test_regular_user_cannot_access_error_logs(): void
    {
        $response = $this->actingAs($this->regularUser)->get('/admin/error-logs');

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_error_logs(): void
    {
        $response = $this->get('/admin/error-logs');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_single_error_log(): void
    {
        $errorLog = ErrorLog::factory()->create();

        $response = $this->actingAs($this->admin)->get("/admin/error-logs/{$errorLog->id}");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('ErrorLogs/Show')
            ->has('errorLog')
        );
    }

    public function test_admin_can_update_error_status(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(
            \Src\Domain\Authorization\Entities\Role::where('name', 'Super Admin')->first()
        );

        $errorLog = ErrorLog::factory()->create([
            'status' => ErrorLogStatus::New,
        ]);

        $response = $this->actingAs($admin)->patch("/admin/error-logs/{$errorLog->id}/status", [
            'status' => 'resolved',
            'notes' => 'Fixed the issue',
        ]);

        $response->assertRedirect();

        $errorLog->refresh();
        $this->assertEquals(ErrorLogStatus::Resolved, $errorLog->status);
        $this->assertEquals('Fixed the issue', $errorLog->notes);
        $this->assertEquals($admin->id, $errorLog->resolved_by);
        $this->assertNotNull($errorLog->resolved_at);
    }

    public function test_error_logs_can_be_filtered_by_severity(): void
    {
        ErrorLog::factory()->count(3)->create(['severity' => ErrorLogSeverity::Critical]);
        ErrorLog::factory()->count(2)->create(['severity' => ErrorLogSeverity::Warning]);

        $response = $this->actingAs($this->admin)->get('/admin/error-logs?severity=critical');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('errorLogs.data', 3)
        );
    }

    public function test_error_logs_can_be_filtered_by_status(): void
    {
        ErrorLog::factory()->count(4)->create(['status' => ErrorLogStatus::New]);
        ErrorLog::factory()->count(1)->resolved()->create();

        $response = $this->actingAs($this->admin)->get('/admin/error-logs?status=new');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('errorLogs.data', 4)
        );
    }

    public function test_admin_can_purge_errors_by_date_range(): void
    {
        // Old errors
        ErrorLog::factory()->count(5)->create([
            'created_at' => now()->subDays(60),
        ]);

        // Recent errors
        ErrorLog::factory()->count(3)->create([
            'created_at' => now()->subDays(5),
        ]);

        $response = $this->actingAs($this->admin)->delete('/admin/error-logs/purge', [
            'date_from' => now()->subDays(90)->toDateString(),
            'date_to' => now()->subDays(30)->toDateString(),
            'confirm' => true,
        ]);

        $response->assertRedirect();
        $this->assertEquals(3, ErrorLog::count()); // Only recent ones remain
    }

    public function test_statistics_are_returned_with_index(): void
    {
        ErrorLog::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)->get('/admin/error-logs');

        $response->assertInertia(fn ($page) => $page
            ->has('statistics')
            ->has('statistics.total')
            ->has('statistics.openCount')
            ->has('statistics.resolutionRate')
        );
    }
}
