<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Spatie\LaravelData\Data;

final class WorkspaceData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $country_code,
        public string $country_name,
    ) {}
}
