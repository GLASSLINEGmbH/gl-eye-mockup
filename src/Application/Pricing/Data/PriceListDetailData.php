<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Illuminate\Support\Collection;
use Spatie\LaravelData\Data;

final class PriceListDetailData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $currency,
        public WorkspaceData $workspace,
        public bool $is_default,
        public bool $active,
        /** @var Collection<PriceData> */
        public Collection $prices,
        /** @var Collection<CustomProductPriceData> */
        public Collection $customProducts,
        public ?array $pagination = null,
    ) {}
}
