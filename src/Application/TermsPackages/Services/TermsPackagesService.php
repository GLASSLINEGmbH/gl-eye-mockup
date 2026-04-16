<?php

namespace Src\Application\TermsPackages\Services;

use Illuminate\Support\Collection;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface;

/**
 * Shared service for TermsPackages that can be used across domains
 * (Customers, Offers, etc.)
 */
final class TermsPackagesService
{
    public function __construct(
        private TermsPackageRepositoryInterface $repository
    ) {}

    /**
     * Get all packages for a workspace
     */
    public function getPackagesForWorkspace(int $workspaceId): Collection
    {
        return $this->repository->findByWorkspace($workspaceId);
    }

    /**
     * Get the default package for a workspace
     */
    public function getDefaultForWorkspace(int $workspaceId): ?TermsPackage
    {
        return $this->repository->getDefaultForWorkspace($workspaceId);
    }

    /**
     * Get a specific package by ID with relationships
     */
    public function getPackageById(int $id): ?TermsPackage
    {
        return $this->repository->findById($id);
    }
}
