<?php

namespace Src\Infrastructure\TermsPackages\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface;

final class EloquentTermsPackageRepository implements TermsPackageRepositoryInterface
{
    public function findById(int $id): ?TermsPackage
    {
        return TermsPackage::with([
            'paymentTermType',
            'deliveryTermType',
            'shippingMethodType',
            'paymentOptions',
            'deliveryOptions',
            'shippingMethodOptions',
        ])->find($id);
    }

    public function findByWorkspace(int $workspaceId): Collection
    {
        return TermsPackage::with([
            'paymentTermType',
            'deliveryTermType',
            'shippingMethodType',
            'paymentOptions',
            'deliveryOptions',
            'shippingMethodOptions',
        ])
            ->where('workspace_id', $workspaceId)
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();
    }

    public function getDefaultForWorkspace(int $workspaceId): ?TermsPackage
    {
        return TermsPackage::with([
            'paymentTermType',
            'deliveryTermType',
            'shippingMethodType',
            'paymentOptions',
            'deliveryOptions',
            'shippingMethodOptions',
        ])
            ->where('workspace_id', $workspaceId)
            ->where('is_default', true)
            ->first();
    }

    public function save(TermsPackage $package): void
    {
        $package->save();
    }

    public function delete(TermsPackage $package): void
    {
        $package->delete();
    }
}
