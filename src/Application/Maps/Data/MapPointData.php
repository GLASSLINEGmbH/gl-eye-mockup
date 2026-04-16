<?php

declare(strict_types=1);

namespace Src\Application\Maps\Data;

use Spatie\LaravelData\Data;

final class MapPointData extends Data
{
    public function __construct(
        public int $id,
        public string $type, // 'customer' | 'lead'
        public ?string $name,
        public ?string $company,
        public ?string $email,
        public ?string $phone,
        public ?string $website,
        public ?string $street,
        public ?string $city,
        public ?string $postalCode,
        public ?string $state,
        public ?int $countryId,
        public ?string $countryName,
        public ?float $lat,
        public ?float $lng,
        public ?int $totalOrders,
        public ?float $totalValue,
        /** @var array<int, float> */
        public array $revenueByYear,
        /** @var array<int, float> */
        public array $offerVolumeByYear,
        /** @var array<string> */
        public array $colors,
        public bool $isExistingCustomer,
        public bool $mapVisited,
        public ?string $mapLastVisitedAt,
        public string $mapShape,
        public ?string $mapNotes,
        public ?string $industry,
        public ?int $industryId,
        public ?string $priority_color = null,
        public bool $boxGiven = false,
        public ?string $assignedUser = null,
        public ?int $regionId = null,
    ) {}
}
