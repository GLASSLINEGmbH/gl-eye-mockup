<?php

declare(strict_types=1);

namespace Src\Domain\Maps\ValueObjects;

use InvalidArgumentException;

final readonly class MapCoordinates
{
    public function __construct(
        public float $latitude,
        public float $longitude
    ) {
        if ($latitude < -90 || $latitude > 90) {
            throw new InvalidArgumentException(
                "Latitude must be between -90 and 90, got {$latitude}"
            );
        }

        if ($longitude < -180 || $longitude > 180) {
            throw new InvalidArgumentException(
                "Longitude must be between -180 and 180, got {$longitude}"
            );
        }
    }

    public function toArray(): array
    {
        return [
            'lat' => $this->latitude,
            'lng' => $this->longitude,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            latitude: (float) ($data['lat'] ?? $data['latitude']),
            longitude: (float) ($data['lng'] ?? $data['longitude'])
        );
    }
}
