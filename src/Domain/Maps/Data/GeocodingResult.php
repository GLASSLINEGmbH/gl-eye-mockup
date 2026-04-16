<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Data;

use Src\Domain\Maps\ValueObjects\MapCoordinates;

final readonly class GeocodingResult
{
    public function __construct(
        public MapCoordinates $coordinates,
        public ?array $viewport = null,
        public ?string $locationType = null,
        public bool $partialMatch = false,
        public ?string $state = null,
        public ?string $placeId = null,
        public ?string $city = null,
        public ?string $postalCode = null,
        public ?string $countryCode = null,
        public ?string $formattedAddress = null,
    ) {}
}
