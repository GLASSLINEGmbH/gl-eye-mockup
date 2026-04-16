<?php

namespace Tests\Feature\Analytics;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Infrastructure\Maps\Repositories\EloquentMapAnalyticsRepository;
use Tests\TestCase;

class SellerParticipationCountTest extends TestCase
{
    use RefreshDatabase;

    private EloquentMapAnalyticsRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        $this->repository = new EloquentMapAnalyticsRepository();
    }

    protected function tearDown(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        parent::tearDown();
    }

    private function createUser(int $id, string $name): void
    {
        DB::table('users')->insert([
            'id' => $id,
            'name' => $name,
            'email' => strtolower($name) . '@test.com',
            'password' => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createWorkspaceWithCountry(int $id, string $name): void
    {
        $countryId = $id;
        DB::table('countries')->insert([
            'id' => $countryId,
            'name' => $name,
            'code' => 'C' . $id,
            'phone_code' => '+' . $id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('workspaces')->insert([
            'id' => $id,
            'name' => $name,
            'slug' => Str::slug($name),
            'country_id' => $countryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createCustomer(int $id, string $name, int $workspaceId): void
    {
        DB::table('customers')->insert([
            'id' => $id,
            'name' => $name,
            'workspace_id' => $workspaceId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createVisit(int $id, int $userId, int $visitableId, string $visitedAt, bool $isExternal = false): int
    {
        DB::table('map_visits')->insert([
            'id' => $id,
            'user_id' => $userId,
            'visitable_id' => $visitableId,
            'visitable_type' => 'Src\\Domain\\Customers\\Entities\\Customer',
            'visited_at' => $visitedAt,
            'visit_type' => 'on_site_visit',
            'is_external' => $isExternal,
            'box_given' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function addParticipant(int $visitId, int $userId): void
    {
        DB::table('map_visit_participants')->insert([
            'map_visit_id' => $visitId,
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /** @test */
    public function participated_visits_excludes_own_visits(): void
    {
        $this->createUser(1, 'Dirk');
        $this->createUser(2, 'Sebastian');
        $this->createWorkspaceWithCountry(1, 'Deutschland');
        $this->createCustomer(100, 'Test Customer', 1);

        // Dirk's visit where Sebastian participates (should count)
        $this->addParticipant($this->createVisit(1, 1, 100, '2026-01-15 10:00:00'), 2);

        // Sebastian's OWN visit where he's also listed as participant (should NOT count)
        $this->addParticipant($this->createVisit(2, 2, 100, '2026-01-16 10:00:00'), 2);

        $dateRange = new DateRange(
            now()->startOfYear(),
            now()->endOfYear()
        );

        $results = $this->repository->getSellerPerformanceMetrics($dateRange, null, 1);
        $sebastian = $results->firstWhere('user_name', 'Sebastian');

        $this->assertNotNull($sebastian, 'Sebastian should appear in results');
        $this->assertEquals(1, (int) $sebastian->total_visits, 'Sebastian should have 1 own visit');
        $this->assertEquals(1, (int) $sebastian->participated_visits, 'Only participation in others\' visits should count');
    }

    /** @test */
    public function participated_visits_respects_workspace_filter(): void
    {
        $this->createUser(1, 'Dirk');
        $this->createUser(2, 'Sebastian');
        $this->createWorkspaceWithCountry(1, 'Deutschland');
        $this->createWorkspaceWithCountry(2, 'Oesterreich');
        $this->createCustomer(100, 'German Customer', 1);
        $this->createCustomer(200, 'Austrian Customer', 2);

        // Dirk visits German customer, Sebastian participates
        $this->addParticipant($this->createVisit(1, 1, 100, '2026-01-15 10:00:00'), 2);

        // Dirk visits Austrian customer, Sebastian participates
        $this->addParticipant($this->createVisit(2, 1, 200, '2026-01-16 10:00:00'), 2);

        // Sebastian has own visit in Germany so he appears in workspace 1
        $this->createVisit(3, 2, 100, '2026-01-17 10:00:00');

        $dateRange = new DateRange(
            now()->startOfYear(),
            now()->endOfYear()
        );

        $results = $this->repository->getSellerPerformanceMetrics($dateRange, null, 1);
        $sebastian = $results->firstWhere('user_name', 'Sebastian');

        $this->assertNotNull($sebastian);
        $this->assertEquals(1, (int) $sebastian->participated_visits, 'Should only count participations in workspace 1 visits');
    }

    /** @test */
    public function participated_visits_respects_is_external_filter(): void
    {
        $this->createUser(1, 'Dirk');
        $this->createUser(2, 'Sebastian');
        $this->createWorkspaceWithCountry(1, 'Deutschland');
        $this->createCustomer(100, 'Test Customer', 1);

        // Internal visit by Dirk, Sebastian participates
        $this->addParticipant($this->createVisit(1, 1, 100, '2026-01-15 10:00:00', false), 2);

        // External visit by Dirk, Sebastian participates
        $this->addParticipant($this->createVisit(2, 1, 100, '2026-01-16 10:00:00', true), 2);

        // Sebastian's own internal visit (so he shows up in internal results)
        $this->createVisit(3, 2, 100, '2026-01-17 10:00:00', false);

        $dateRange = new DateRange(
            now()->startOfYear(),
            now()->endOfYear()
        );

        // Internal leaderboard — should only count internal participation
        $internalResults = $this->repository->getSellerPerformanceMetrics($dateRange, null, 1, false);
        $sebastian = $internalResults->firstWhere('user_name', 'Sebastian');

        $this->assertNotNull($sebastian);
        $this->assertEquals(1, (int) $sebastian->participated_visits, 'Should only count participations in internal visits');
    }

    /** @test */
    public function participant_only_users_appear_in_leaderboard(): void
    {
        $this->createUser(1, 'Dirk');
        $this->createUser(2, 'Thomas'); // Team leader with no own visits
        $this->createWorkspaceWithCountry(1, 'Deutschland');
        $this->createCustomer(100, 'Test Customer', 1);

        // Dirk creates 2 visits, Thomas participates in both
        $this->addParticipant($this->createVisit(1, 1, 100, '2026-01-15 10:00:00'), 2);
        $this->addParticipant($this->createVisit(2, 1, 100, '2026-01-16 10:00:00'), 2);

        // Thomas has NO own visits

        $dateRange = new DateRange(
            now()->startOfYear(),
            now()->endOfYear()
        );

        $results = $this->repository->getSellerPerformanceMetrics($dateRange, null, 1);
        $thomas = $results->firstWhere('user_name', 'Thomas');

        $this->assertNotNull($thomas, 'Participant-only users should appear in the leaderboard');
        $this->assertEquals(0, (int) $thomas->total_visits, 'Should have 0 own visits');
        $this->assertEquals(2, (int) $thomas->participated_visits, 'Should show correct participation count');
    }
}
