<?php

declare(strict_types=1);

namespace Src\Infrastructure\Authorization\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Authorization\Contracts\PolicyDiscoveryInterface;
use Src\Domain\Authorization\Repositories\PermissionAssignmentRepositoryInterface;
use Src\Domain\Authorization\Repositories\PermissionRepositoryInterface;
use Src\Domain\Authorization\Repositories\RoleRepositoryInterface;
use Src\Infrastructure\Authorization\Repositories\EloquentPermissionAssignmentRepository;
use Src\Infrastructure\Authorization\Repositories\EloquentPermissionRepository;
use Src\Infrastructure\Authorization\Repositories\EloquentRoleRepository;
use Src\Infrastructure\Authorization\Services\DatabasePermissionResolver;
use Src\Infrastructure\Authorization\Services\LaravelPolicyDiscovery;

class AuthorizationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interfaces to Eloquent implementations
        $this->app->singleton(RoleRepositoryInterface::class, EloquentRoleRepository::class);
        $this->app->singleton(PermissionRepositoryInterface::class, EloquentPermissionRepository::class);
        $this->app->singleton(PermissionAssignmentRepositoryInterface::class, EloquentPermissionAssignmentRepository::class);

        // Bind core services
        $this->app->singleton(PolicyDiscoveryInterface::class, LaravelPolicyDiscovery::class);
        $this->app->singleton(PermissionResolverInterface::class, DatabasePermissionResolver::class);
    }

    public function boot(): void
    {
        // Automatically discover and register policies
        $this->registerPolicies();

        // Register dynamic permission check for string-based permissions
        Gate::before(function ($user, $ability, $params) {
            // If it's a model-based policy check, $params will contain the model.
            // If it's a generic check like Gate::allows('users.view-any'), $ability is the key.

            // For now, only handle standard permission keys (those containing a dot)
            // or the super-admin wildcard '*'.
            if ($ability === '*' || str_contains($ability, '.')) {
                $resolver = $this->app->make(PermissionResolverInterface::class);

                if ($ability === '*') {
                    // Check if user has any role that grants '*'
                    // Or if they are explicitly granted '*'
                    return $resolver->resolve($user->id, '*', '*');
                }

                [$resource, $action] = explode('.', $ability);

                return $resolver->resolve($user->id, $resource, $action);
            }

            return null; // Fall through to registered policies
        });
    }

    private function registerPolicies(): void
    {
        $policyDiscovery = $this->app->make(PolicyDiscoveryInterface::class);
        $policies = $policyDiscovery->discoverPolicies();

        foreach ($policies as $modelClass => $policyClass) {
            Gate::policy($modelClass, $policyClass);
        }
    }
}
