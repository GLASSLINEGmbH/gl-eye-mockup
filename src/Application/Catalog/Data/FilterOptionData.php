<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Data;

use Spatie\LaravelData\Data;

class FilterOptionData extends Data
{
    public function __construct(
        public string $value,
        public string $label,
        public int $count,
    ) {}
}
