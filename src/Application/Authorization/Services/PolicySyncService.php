<?php

declare(strict_types=1);

namespace Src\Application\Authorization\Services;

use Src\Domain\Authorization\Contracts\PolicyDiscoveryInterface;
use Src\Domain\Authorization\Repositories\PermissionRepositoryInterface;

/**
 * Service to sync permissions from discovered policies into the database.
 */
final readonly class PolicySyncService
{
    public function __construct(
        private PolicyDiscoveryInterface $policyDiscovery,
        private PermissionRepositoryInterface $permissionRepository
    ) {}

    /**
     * Discover all policies and sync their permissions to the database.
     *
     * @return array{synced: int, policies: array<string, string>}
     */
    public function syncPermissions(): array
    {
        $policies = $this->policyDiscovery->discoverPolicies();
        $permissions = [];

        foreach ($policies as $modelClass => $policyClass) {
            $resourceName = class_basename($modelClass);

            // Extract all public methods from the policy (these are the permission actions)
            $reflectionClass = new \ReflectionClass($policyClass);
            $methods = $reflectionClass->getMethods(\ReflectionMethod::IS_PUBLIC);

            foreach ($methods as $method) {
                // Skip magic methods and constructor
                if (str_starts_with($method->name, '__')) {
                    continue;
                }

                $permissions[] = [
                    'resource' => $resourceName,
                    'action' => $method->name,
                    'description' => "Permission to {$method->name} {$resourceName}",
                ];
            }
        }

        // Sync to database
        $this->permissionRepository->syncFromPolicies($permissions);

        return [
            'synced' => count($permissions),
            'policies' => $policies,
        ];
    }
}
