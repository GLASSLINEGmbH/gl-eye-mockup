<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Spatie\LaravelData\Data;

final class PriceListData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $currency,
        public WorkspaceData $workspace,
        public int $prices_count,
        public bool $is_default,
        public bool $active,
    ) {}
}
