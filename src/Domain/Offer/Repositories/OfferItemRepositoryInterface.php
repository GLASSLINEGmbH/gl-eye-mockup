<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Offer\Entities\OfferItem;

interface OfferItemRepositoryInterface
{
    public function findById(int $id): ?OfferItem;

    public function getByOfferId(int $offerId): Collection;

    public function save(OfferItem $item): void;

    public function delete(OfferItem $item): void;

    public function deleteByOfferId(int $offerId): void;
}
