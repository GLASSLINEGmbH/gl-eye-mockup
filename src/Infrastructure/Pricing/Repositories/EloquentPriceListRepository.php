<?php

declare(strict_types=1);

namespace Src\Infrastructure\Pricing\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;

final class EloquentPriceListRepository implements PriceListRepositoryInterface
{
    public function findById(int $id): ?PriceList
    {
        return PriceList::find($id);
    }

    public function findAll(): Collection
    {
        return PriceList::all();
    }

    public function findAllWithWorkspace(): Collection
    {
        return PriceList::with(['workspace.country'])
            ->withCount('prices')
            ->get();
    }

    public function save(PriceList $priceList): void
    {
        $priceList->save();
    }

    public function delete(PriceList $priceList): void
    {
        $priceList->delete();
    }
}
