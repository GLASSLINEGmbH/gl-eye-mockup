<?php

namespace Tests\Feature\Domain\Offer\Feature;

use App\Mail\OfferSentMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Tests\TestCase;

class SendOfferTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected $workspace;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        $this->workspace = \Src\Domain\Workspace\Entities\Workspace::factory()->create();

        $this->user = \Src\Domain\Users\Entities\User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspaceId($this->workspace->id);
        $this->user->refresh();

        // Grant wildcard permission for offers
        $role = \Src\Domain\Authorization\Entities\Role::create(['name' => 'test-role']);
        $permission = \Src\Domain\Authorization\Entities\Permission::create(['resource' => '*', 'action' => '*', 'description' => 'All permissions']);

        \Src\Domain\Authorization\Entities\PermissionAssignment::create([
            'permission_id' => $permission->id,
            'assignable_id' => $role->id,
            'assignable_type' => 'role',
            'granted' => true,
        ]);

        $this->user->roles()->attach($role);
    }

    public function test_can_send_offer_email()
    {
        $offer = Offer::factory()->create([
            'status' => OfferStatus::Draft,
            'sales_stage' => OfferSalesStage::WrittenOrderReceived,
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)->postJson(route('offers.send', $offer->id), [
            'to' => 'customer@example.com',
            'subject' => 'Offer Test',
            'body' => '<p>Test Body</p>',
        ]);

        $response->assertRedirect();

        // 1. Assert Mail Sent
        Mail::assertSent(OfferSentMail::class, function ($mail) use ($offer) {
            return $mail->offer->id === $offer->id &&
                   $mail->subjectText === 'Offer Test';
        });

        // 2. Assert Outbox Created
        $this->assertDatabaseHas('outbox_emails', [
            'related_id' => $offer->id,
            'to_email' => 'customer@example.com',
            'subject' => 'Offer Test',
        ]);

        // 3. Assert Status Update
        $this->assertEquals(OfferStatus::Sent, $offer->refresh()->status);
        $this->assertEquals(OfferSalesStage::WrittenOrderReceived, $offer->sales_stage);
    }

    public function test_it_tracks_offer_view_via_pixel()
    {
        $offer = Offer::factory()->create([
            'status' => OfferStatus::Sent,
            'viewed_at' => null,
            'view_count' => 0,
            'workspace_id' => $this->workspace->id,
        ]);

        $hash = sha1($offer->id.$offer->created_at->format('Y-m-d H:i:s'));
        $url = route('offers.tracking.pixel', [
            'offer' => $offer->id,
            'hash' => $hash,
            'ts' => time(),
        ]);

        $response = $this->get($url);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');

        $offer->refresh();

        $this->assertNotNull($offer->viewed_at);
        $this->assertEquals(1, $offer->view_count);
        $this->assertEquals(OfferStatus::Sent, $offer->status);
    }

    public function test_pixel_fails_with_invalid_hash()
    {
        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $url = route('offers.tracking.pixel', [
            'offer' => $offer->id,
            'hash' => 'invalid-hash',
        ]);

        $response = $this->get($url);

        $response->assertOk(); // Still returns image

        $offer->refresh();
        $this->assertEquals(0, $offer->view_count);
        $this->assertNull($offer->viewed_at);
    }
}
