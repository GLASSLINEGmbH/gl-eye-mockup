<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Contracts;

/**
 * Discovers policies from domain modules.
 * Scans all domain modules for Policy classes and maps them to their models.
 */
interface PolicyDiscoveryInterface
{
    /**
     * Discover all policies in domain modules.
     *
     * @return array<string, string> [ModelClass => PolicyClass]
     */
    public function discoverPolicies(): array;
}
