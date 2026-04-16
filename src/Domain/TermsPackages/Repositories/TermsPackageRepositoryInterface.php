<?php

namespace Src\Domain\TermsPackages\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\TermsPackages\Entities\TermsPackage;

interface TermsPackageRepositoryInterface
{
    public function findById(int $id): ?TermsPackage;

    public function findByWorkspace(int $workspaceId): Collection;

    public function getDefaultForWorkspace(int $workspaceId): ?TermsPackage;

    public function save(TermsPackage $package): void;

    public function delete(TermsPackage $package): void;
}
