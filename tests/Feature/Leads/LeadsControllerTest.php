<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class LeadsControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        $this->workspace = Workspace::factory()->create();
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);

        // Set active workspace via preference
        $this->user->setActiveWorkspaceId($this->workspace->id);
        $this->user->refresh();

        // Assign wildcard permissions for full access
        $role = \Src\Domain\Authorization\Entities\Role::create(['name' => 'Admin']);
        $permission = \Src\Domain\Authorization\Entities\Permission::firstOrCreate(['resource' => '*', 'action' => '*']);
        \Src\Domain\Authorization\Entities\PermissionAssignment::create([
            'permission_id' => $permission->id,
            'assignable_id' => $role->id,
            'assignable_type' => 'role',
            'granted' => true,
        ]);
        $this->user->roles()->attach($role);
    }

    public function test_it_can_list_leads(): void
    {
        Lead::factory()->count(3)->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('leads.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Leads/Index')
            ->has('leads.data', 3)
        );
    }

    public function test_it_can_filter_leads_by_date(): void
    {
        // Create a lead yesterday
        Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_at' => now()->subDay(),
        ]);

        // Create a lead today
        Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
            'created_at' => now(),
        ]);

        // Filter for today
        $response = $this->actingAs($this->user)->get(route('leads.index', [
            'dateFrom' => now()->toDateString(),
            'dateTo' => now()->toDateString(),
        ]));

        $response->assertInertia(fn ($page) => $page
            ->has('leads.data', 1)
        );

        // Filter for yesterday
        $response = $this->actingAs($this->user)->get(route('leads.index', [
            'dateFrom' => now()->subDay()->toDateString(),
            'dateTo' => now()->subDay()->toDateString(),
        ]));

        $response->assertInertia(fn ($page) => $page
            ->has('leads.data', 1)
        );

        // Filter for all
        $response = $this->actingAs($this->user)->get(route('leads.index', [
            'dateFrom' => now()->subDays(2)->toDateString(),
            'dateTo' => now()->toDateString(),
        ]));

        $response->assertInertia(fn ($page) => $page
            ->has('leads.data', 2)
        );
    }

    public function test_it_can_store_a_lead(): void
    {
        $payload = [
            'company_name' => 'Test Lead Corp',
            'contact_name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'status' => LeadStatus::NEW->value,
            'priority' => LeadPriority::HIGH->value,
            'notes' => 'Some initial notes',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('leads.store'), $payload);

        $response->assertRedirect(route('leads.index'));
        $this->assertDatabaseHas('leads', [
            'contact_name' => 'John Doe',
            'contact_email' => 'john@example.com',
            'workspace_id' => $this->workspace->id,
        ]);
        $this->assertDatabaseHas('lead_companies', [
            'name' => 'Test Lead Corp',
        ]);
    }

    public function test_it_can_show_lead_details(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('leads.show', $lead->id));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Leads/Show')
            ->where('lead.id', $lead->id)
        );
    }

    public function test_it_can_update_lead_status(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
            'status' => LeadStatus::NEW,
        ]);

        $response = $this->actingAs($this->user)
            ->patch(route('leads.updateStatus', $lead->id), [
                'status' => LeadStatus::IN_PROGRESS->value,
            ]);

        $response->assertRedirect();
        $this->assertEquals(LeadStatus::IN_PROGRESS, $lead->refresh()->status);
    }

    public function test_it_can_update_lead_priority(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
            'priority' => LeadPriority::LOW,
        ]);

        $response = $this->actingAs($this->user)
            ->patch(route('leads.updatePriority', $lead->id), [
                'priority' => LeadPriority::VERY_HIGH->value,
            ]);

        $response->assertRedirect();
        $this->assertEquals(LeadPriority::VERY_HIGH, $lead->refresh()->priority);
    }

    public function test_it_can_assign_lead_to_users(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);
        $otherUser = User::factory()->create();
        $otherUser->workspaces()->attach($this->workspace);
        $otherUser->setActiveWorkspaceId($this->workspace->id);

        $role = \Src\Domain\Authorization\Entities\Role::firstOrCreate(['name' => 'Sales Representative']);
        $otherUser->roles()->attach($role);

        $response = $this->actingAs($this->user)
            ->patch(route('leads.assign', $lead->id), [
                'user_ids' => [$otherUser->id],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('lead_user', [
            'lead_id' => $lead->id,
            'user_id' => $otherUser->id,
        ]);
    }

    public function test_it_can_add_note_to_lead(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('leads.addNote', $lead->id), [
                'note' => 'Test note content',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('lead_notes', [
            'lead_id' => $lead->id,
            'note' => 'Test note content',
            'user_id' => $this->user->id,
        ]);
    }

    public function test_it_can_block_and_unblock_lead(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
            'is_blocked' => false,
        ]);

        // Block
        $this->actingAs($this->user)
            ->patch(route('leads.block', $lead->id))
            ->assertRedirect();

        $this->assertTrue($lead->refresh()->is_blocked);

        // Unblock
        $this->actingAs($this->user)
            ->patch(route('leads.unblock', $lead->id))
            ->assertRedirect();

        $this->assertFalse($lead->refresh()->is_blocked);
    }

    public function test_it_can_manage_notes(): void
    {
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);
        $note = \Src\Domain\Leads\Entities\LeadNote::create([
            'lead_id' => $lead->id,
            'user_id' => $this->user->id,
            'note' => 'Initial note',
        ]);

        // Update Note
        $this->actingAs($this->user)
            ->patch(route('leads.updateNote', $note->id), [
                'note' => 'Updated note',
            ])->assertRedirect();

        $this->assertEquals('Updated note', $note->refresh()->note);

        // Delete Note
        $this->actingAs($this->user)
            ->delete(route('leads.deleteNote', $note->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('lead_notes', ['id' => $note->id]);
    }

    public function test_it_can_manage_reminders(): void
    {
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);

        // Store Reminder
        $remindAt = now()->addDays(1)->format('Y-m-d H:i:s');
        $this->actingAs($this->user)
            ->post(route('leads.storeReminder', $lead->id), [
                'title' => 'Follow up',
                'remind_at' => $remindAt,
            ])
            ->assertRedirect();

        $reminder = \Src\Domain\Leads\Entities\LeadReminder::where('lead_id', $lead->id)->first();
        $this->assertNotNull($reminder);

        // Update Reminder
        $this->actingAs($this->user)
            ->patch(route('leads.updateReminder', $reminder->id), [
                'title' => 'Urgent Follow up',
                'remind_at' => $remindAt,
                'is_completed' => true,
            ])->assertRedirect();

        tap($reminder->refresh(), function ($r) {
            $this->assertEquals('Urgent Follow up', $r->title);
            $this->assertTrue($r->is_completed);
        });

        // Delete Reminder
        $this->actingAs($this->user)
            ->delete(route('leads.deleteReminder', $reminder->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('lead_reminders', ['id' => $reminder->id]);
    }

    public function test_it_can_update_interaction(): void
    {
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);

        $this->actingAs($this->user)
            ->patch(route('leads.updateInteraction', $lead->id), [
                'called' => true,
                'emailed' => false,
            ])->assertRedirect();

        $this->assertDatabaseHas('lead_interactions', [
            'lead_id' => $lead->id,
            'called' => true,
        ]);
    }

    public function test_it_can_diagnose_leads(): void
    {
        Lead::factory()->count(2)->create([
            'workspace_id' => $this->workspace->id,
            'assigned_to_user_id' => null,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('leads.diagnose'));

        $response->assertOk();
        $response->assertJsonPath('data.unassigned.count', 2);
    }

    public function test_it_can_upload_lead_file(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);
        $file = \Illuminate\Http\UploadedFile::fake()->create('contract.pdf', 100);

        $this->actingAs($this->user)
            ->post(route('leads.storeFile', $lead->id), [
                'file' => $file,
            ])->assertRedirect();

        $this->assertDatabaseHas('lead_files', [
            'lead_id' => $lead->id,
            'filename' => 'contract.pdf',
        ]);
    }

    public function test_it_can_match_customers(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('leads.matchCustomers'));

        $response->assertRedirect();
    }

    public function test_it_can_trigger_auto_assign(): void
    {
        \Illuminate\Support\Facades\Artisan::shouldReceive('call')
            ->once()
            ->with('leads:assign')
            ->andReturn(0);

        \Illuminate\Support\Facades\Artisan::shouldReceive('output')
            ->andReturn('Success');

        $response = $this->actingAs($this->user)
            ->post(route('leads.autoAssign'));

        $response->assertOk();
        $response->assertJsonPath('status', 'success');
    }
}
