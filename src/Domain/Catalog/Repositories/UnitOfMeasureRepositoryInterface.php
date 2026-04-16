<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Repositories;

use Src\Domain\Catalog\Entities\UnitOfMeasure;

interface UnitOfMeasureRepositoryInterface
{
    /**
     * Find unit of measure by code.
     */
    public function findByCode(string $code): ?UnitOfMeasure;

    /**
     * Create a new unit of measure.
     */
    public function create(array $data): UnitOfMeasure;

    /**
     * Find or create unit of measure by code.
     */
    public function findOrCreate(string $code, array $createData = []): UnitOfMeasure;
}
