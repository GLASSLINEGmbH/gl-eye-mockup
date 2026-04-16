<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Offer\Policies;

use Mockery;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Policies\OfferPolicy;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class OfferPolicyTest extends TestCase
{
    private OfferPolicy $policy;

    private $permissionResolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->permissionResolver = Mockery::mock(PermissionResolverInterface::class);
        $this->policy = new OfferPolicy($this->permissionResolver);
    }

    public function test_view_any_returns_true_if_user_has_permission(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;

        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);

        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'view-any')
            ->andReturn(true);

        $this->assertTrue($this->policy->viewAny($user));
    }

    public function test_view_returns_false_if_user_cannot_view_any(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;

        $offer = new Offer;
        $offer->user_id = 1;
        $offer->workspace_id = 1;

        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);

        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'view-any')
            ->andReturn(false);

        $this->assertFalse($this->policy->view($user, $offer));
    }

    public function test_view_returns_false_if_workspace_mismatch(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasWorkspaceAccess')->with(99)->andReturn(false);

        $offer = new Offer;
        $offer->workspace_id = 99;

        // Mock permission checks passing
        $this->permissionResolver->shouldReceive('resolve')->andReturn(true);

        $this->assertFalse($this->policy->view($user, $offer));
    }

    public function test_view_returns_true_if_owner(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasWorkspaceAccess')->with(1)->andReturn(true);

        $offer = new Offer;
        $offer->user_id = 1;
        $offer->workspace_id = 1;

        // Permissions
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'view-any')
            ->andReturn(true);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'offers', 'view-all')
            ->andReturn(false); // No global view

        $this->assertTrue($this->policy->view($user, $offer));
    }

    public function test_view_returns_true_if_has_view_all_permission(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasWorkspaceAccess')->with(1)->andReturn(true);

        $offer = new Offer;
        $offer->user_id = 2; // Not owner
        $offer->workspace_id = 1;

        // Permissions
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'view-any')
            ->andReturn(true);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'offers', 'view-all')
            ->andReturn(true); // Has global view

        $this->assertTrue($this->policy->view($user, $offer));
    }

    public function test_update_returns_true_if_owner(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasWorkspaceAccess')->with(1)->andReturn(true);

        $offer = new Offer;
        $offer->user_id = 1;
        $offer->workspace_id = 1;

        // Permissions
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'update')
            ->andReturn(true);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'offers', 'manage-all')
            ->andReturn(false);

        $this->assertTrue($this->policy->update($user, $offer));
    }

    public function test_update_returns_true_if_manage_all_permission(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasWorkspaceAccess')->with(1)->andReturn(true);

        $offer = new Offer;
        $offer->user_id = 2; // Not owner
        $offer->workspace_id = 1;

        // Permissions
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'update')
            ->andReturn(true);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'offers', 'manage-all')
            ->andReturn(true);

        $this->assertTrue($this->policy->update($user, $offer));
    }

    public function test_update_returns_false_if_not_owner_and_no_permission(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasWorkspaceAccess')->with(1)->andReturn(true);

        $offer = new Offer;
        $offer->user_id = 2; // Not owner
        $offer->workspace_id = 1;

        // Permissions
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, '*', '*')
            ->andReturn(false);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'orders', 'update')
            ->andReturn(true);
        $this->permissionResolver
            ->shouldReceive('resolve')
            ->with($user->id, 'offers', 'manage-all')
            ->andReturn(false);

        $this->assertFalse($this->policy->update($user, $offer));
    }
}
