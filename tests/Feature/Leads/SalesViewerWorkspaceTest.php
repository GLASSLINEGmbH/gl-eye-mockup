<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

/**
 * Tests that the SalesViewer import handler correctly resolves workspace
 * from the incoming country code instead of defaulting to Deutschland.
 */
class SalesViewerWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private Country $germany;

    private Country $austria;

    private Country $switzerland;

    private Workspace $workspaceDe;

    private Workspace $workspaceAt;

    private Workspace $workspaceCh;

    protected function setUp(): void
    {
        parent::setUp();

        $this->germany = Country::factory()->create(['id' => 1, 'code' => 'DE', 'name' => 'Deutschland']);
        $this->austria = Country::factory()->create(['id' => 2, 'code' => 'AT', 'name' => 'Österreich']);
        $this->switzerland = Country::factory()->create(['id' => 15, 'code' => 'CH', 'name' => 'Switzerland']);

        $this->workspaceDe = Workspace::factory()->create(['id' => 1, 'name' => 'Deutschland', 'country_id' => $this->germany->id]);
        $this->workspaceAt = Workspace::factory()->create(['id' => 2, 'name' => 'Österreich', 'country_id' => $this->austria->id]);
        $this->workspaceCh = Workspace::factory()->create(['id' => 15, 'name' => 'Switzerland', 'country_id' => $this->switzerland->id]);
    }

    #[Test]
    public function resolve_workspace_from_country_returns_correct_workspace_for_germany(): void
    {
        $handler = $this->createHandlerWithReflection();
        $result = $this->invokeResolveWorkspace($handler, 'DE');

        $this->assertEquals(1, $result);
    }

    #[Test]
    public function resolve_workspace_from_country_returns_correct_workspace_for_austria(): void
    {
        $handler = $this->createHandlerWithReflection();
        $result = $this->invokeResolveWorkspace($handler, 'AT');

        $this->assertEquals(2, $result);
    }

    #[Test]
    public function resolve_workspace_from_country_returns_correct_workspace_for_switzerland(): void
    {
        $handler = $this->createHandlerWithReflection();
        $result = $this->invokeResolveWorkspace($handler, 'CH');

        $this->assertEquals(15, $result);
    }

    #[Test]
    public function resolve_workspace_from_country_is_case_insensitive(): void
    {
        $handler = $this->createHandlerWithReflection();

        $this->assertEquals(2, $this->invokeResolveWorkspace($handler, 'at'));
        $this->assertEquals(2, $this->invokeResolveWorkspace($handler, 'At'));
        $this->assertEquals(2, $this->invokeResolveWorkspace($handler, 'AT'));
    }

    #[Test]
    public function resolve_workspace_from_country_returns_fallback_for_unknown_country(): void
    {
        $handler = $this->createHandlerWithReflection();
        $result = $this->invokeResolveWorkspace($handler, 'XX');

        $this->assertEquals(1, $result); // Fallback to Deutschland
    }

    #[Test]
    public function resolve_workspace_from_country_returns_fallback_for_empty_country(): void
    {
        $handler = $this->createHandlerWithReflection();
        $result = $this->invokeResolveWorkspace($handler, '');

        $this->assertEquals(1, $result); // Fallback to Deutschland
    }

    #[Test]
    public function all_configured_workspaces_can_be_resolved(): void
    {
        // Create remaining countries/workspaces
        $extraCountries = [
            ['id' => 3, 'code' => 'CZ', 'name' => 'Tschechien', 'ws_id' => 3],
            ['id' => 4, 'code' => 'SK', 'name' => 'Slowakei', 'ws_id' => 4],
            ['id' => 5, 'code' => 'IT', 'name' => 'Italien', 'ws_id' => 5],
            ['id' => 6, 'code' => 'LU', 'name' => 'Luxemburg', 'ws_id' => 6],
            ['id' => 7, 'code' => 'GE', 'name' => 'Georgien', 'ws_id' => 7],
            ['id' => 8, 'code' => 'RS', 'name' => 'Serbien', 'ws_id' => 8],
            ['id' => 9, 'code' => 'RO', 'name' => 'Rumänien', 'ws_id' => 9],
            ['id' => 10, 'code' => 'FR', 'name' => 'Frankreich', 'ws_id' => 10],
            ['id' => 11, 'code' => 'BG', 'name' => 'Bulgarien', 'ws_id' => 11],
            ['id' => 12, 'code' => 'BE', 'name' => 'Belgien', 'ws_id' => 12],
            ['id' => 13, 'code' => 'PL', 'name' => 'Polen', 'ws_id' => 13],
            ['id' => 14, 'code' => 'RU', 'name' => 'Russland', 'ws_id' => 14],
        ];

        foreach ($extraCountries as $data) {
            $country = Country::factory()->create([
                'id' => $data['id'],
                'code' => $data['code'],
                'name' => $data['name'],
            ]);
            Workspace::factory()->create([
                'id' => $data['ws_id'],
                'name' => $data['name'],
                'country_id' => $country->id,
            ]);
        }

        $handler = $this->createHandlerWithReflection();

        $expected = [
            'DE' => 1, 'AT' => 2, 'CH' => 15, 'CZ' => 3, 'SK' => 4,
            'IT' => 5, 'LU' => 6, 'GE' => 7, 'RS' => 8, 'RO' => 9,
            'FR' => 10, 'BG' => 11, 'BE' => 12, 'PL' => 13, 'RU' => 14,
        ];

        foreach ($expected as $code => $workspaceId) {
            $this->assertEquals(
                $workspaceId,
                $this->invokeResolveWorkspace($handler, $code),
                "Country {$code} should resolve to workspace {$workspaceId}"
            );
        }
    }

    /**
     * Create a handler instance for testing the private resolveWorkspaceFromCountry method.
     */
    private function createHandlerWithReflection(): object
    {
        return app(\Src\Application\Leads\Commands\ImportSalesViewerLead\ImportSalesViewerLeadHandler::class);
    }

    /**
     * Invoke the private resolveWorkspaceFromCountry method via reflection.
     */
    private function invokeResolveWorkspace(object $handler, string $countryCode): int
    {
        $reflection = new \ReflectionMethod($handler, 'resolveWorkspaceFromCountry');
        $reflection->setAccessible(true);

        return $reflection->invoke($handler, $countryCode);
    }
}
