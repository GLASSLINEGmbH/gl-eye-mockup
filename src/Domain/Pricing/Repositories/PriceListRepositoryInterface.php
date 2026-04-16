<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Pricing\Entities\PriceList;

interface PriceListRepositoryInterface
{
    public function findById(int $id): ?PriceList;

    public function findAll(): Collection;

    public function findAllWithWorkspace(): Collection;

    public function save(PriceList $priceList): void;

    public function delete(PriceList $priceList): void;
}
