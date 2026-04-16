<?php

declare(strict_types=1);

namespace Src\Application\Maps\Data;

use Spatie\LaravelData\Data;

final class MapFiltersData extends Data
{
    /**
     * @param  array<array{id?: int, code?: string, name: string}>  $countries
     * @param  array<string>  $cities
     */
    public function __construct(
        public array $countries,
        public array $cities
    ) {}
}
