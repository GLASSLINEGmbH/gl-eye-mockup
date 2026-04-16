<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Persistence\Repositories;

use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Catalog\Repositories\UnitOfMeasureRepositoryInterface;

final class EloquentUnitOfMeasureRepository implements UnitOfMeasureRepositoryInterface
{
    public function findByCode(string $code): ?UnitOfMeasure
    {
        return UnitOfMeasure::where('code', $code)->first();
    }

    public function create(array $data): UnitOfMeasure
    {
        return UnitOfMeasure::create($data);
    }

    public function findOrCreate(string $code, array $createData = []): UnitOfMeasure
    {
        return UnitOfMeasure::firstOrCreate(
            ['code' => $code],
            array_merge(['symbol' => $code, 'active' => true], $createData)
        );
    }
}
