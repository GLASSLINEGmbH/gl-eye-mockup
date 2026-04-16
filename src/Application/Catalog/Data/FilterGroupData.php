<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;

class FilterGroupData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
        public int $count,
    ) {}
}
