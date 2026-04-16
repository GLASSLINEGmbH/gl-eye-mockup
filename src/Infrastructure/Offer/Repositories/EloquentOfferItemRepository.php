<?php

declare(strict_types=1);

namespace Src\Infrastructure\Offer\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Offer\Entities\OfferItem;
use Src\Domain\Offer\Repositories\OfferItemRepositoryInterface;

final class EloquentOfferItemRepository implements OfferItemRepositoryInterface
{
    public function findById(int $id): ?OfferItem
    {
        return OfferItem::with(['offer', 'product', 'productVariant'])->find($id);
    }

    public function getByOfferId(int $offerId): Collection
    {
        return OfferItem::where('offer_id', $offerId)
            ->with(['product', 'productVariant'])
            ->orderBy('created_at')
            ->get();
    }

    public function save(OfferItem $item): void
    {
        $item->save();
    }

    public function delete(OfferItem $item): void
    {
        $item->delete();
    }

    public function deleteByOfferId(int $offerId): void
    {
        OfferItem::where('offer_id', $offerId)->delete();
    }
}
