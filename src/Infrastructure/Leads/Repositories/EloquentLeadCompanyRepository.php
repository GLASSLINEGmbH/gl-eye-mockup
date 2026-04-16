<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Leads\Repositories\LeadCompanyRepositoryInterface;

final class EloquentLeadCompanyRepository implements LeadCompanyRepositoryInterface
{
    public function findById(int $id): ?LeadCompany
    {
        return LeadCompany::find($id);
    }

    public function findByFingerprint(string $fingerprint): ?LeadCompany
    {
        return LeadCompany::where('fingerprint', $fingerprint)->first();
    }

    public function search(string $query): Collection
    {
        return LeadCompany::where('name', 'like', "%{$query}%")
            ->limit(20)
            ->get();
    }

    public function save(LeadCompany $company): void
    {
        $company->save();
    }

    public function delete(LeadCompany $company): void
    {
        $company->delete();
    }
}
