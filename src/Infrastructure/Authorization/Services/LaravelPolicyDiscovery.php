<?php

declare(strict_types=1);

namespace Src\Infrastructure\Authorization\Services;

use Src\Domain\Authorization\Contracts\PolicyDiscoveryInterface;

/**
 * Discovers policies from all domain modules by scanning the filesystem.
 */
final class LaravelPolicyDiscovery implements PolicyDiscoveryInterface
{
    /**
     * @return array<string, string> [ModelClass => PolicyClass]
     */
    public function discoverPolicies(): array
    {
        $policies = [];
        $domainPath = base_path('src/Domain');

        if (! is_dir($domainPath)) {
            return $policies;
        }

        $modules = glob($domainPath.'/*', GLOB_ONLYDIR);

        foreach ($modules as $modulePath) {
            $moduleName = basename($modulePath);
            $policiesPath = $modulePath.'/Policies';

            if (! is_dir($policiesPath)) {
                continue;
            }

            $policyFiles = glob($policiesPath.'/*Policy.php');

            foreach ($policyFiles as $policyFile) {
                $policyClass = $this->getClassFromFile($policyFile, $moduleName);
                $modelClass = $this->inferModelClass($policyClass, $moduleName);

                if ($policyClass && $modelClass && class_exists($policyClass)) {
                    $policies[$modelClass] = $policyClass;
                }
            }
        }

        return $policies;
    }

    private function getClassFromFile(string $file, string $moduleName): ?string
    {
        $filename = basename($file, '.php');

        return "Src\\Domain\\{$moduleName}\\Policies\\{$filename}";
    }

    private function inferModelClass(string $policyClass, string $moduleName): ?string
    {
        // ProductPolicy -> Product
        $policyName = class_basename($policyClass);

        if (! str_ends_with($policyName, 'Policy')) {
            return null;
        }

        $modelName = substr($policyName, 0, -6); // Remove 'Policy' suffix

        // Try to find the model in common locations
        $possiblePaths = [
            "Src\\Domain\\{$moduleName}\\Entities\\{$modelName}",
            "Src\\Infrastructure\\{$moduleName}\\Persistence\\Models\\{$modelName}Model",
            "App\\Models\\{$modelName}",
        ];

        foreach ($possiblePaths as $path) {
            if (class_exists($path)) {
                return $path;
            }
        }

        // Return the entity path as default (may not exist yet)
        return "Src\\Domain\\{$moduleName}\\Entities\\{$modelName}";
    }
}
