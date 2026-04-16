<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Leads\Entities\LeadCompany;

interface LeadCompanyRepositoryInterface
{
    public function findById(int $id): ?LeadCompany;

    public function findByFingerprint(string $fingerprint): ?LeadCompany;

    public function search(string $query): Collection;

    public function save(LeadCompany $company): void;

    public function delete(LeadCompany $company): void;
}
