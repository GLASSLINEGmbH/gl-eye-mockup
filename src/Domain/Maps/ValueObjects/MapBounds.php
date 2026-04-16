<?php

declare(strict_types=1);

namespace Src\Domain\Maps\ValueObjects;

final readonly class MapBounds
{
    public function __construct(
        public float $north,
        public float $south,
        public float $east,
        public float $west
    ) {}

    public function contains(MapCoordinates $coords): bool
    {
        return $coords->latitude >= $this->south
            && $coords->latitude <= $this->north
            && $coords->longitude >= $this->west
            && $coords->longitude <= $this->east;
    }

    public function toArray(): array
    {
        return [
            'north' => $this->north,
            'south' => $this->south,
            'east' => $this->east,
            'west' => $this->west,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            north: (float) $data['north'],
            south: (float) $data['south'],
            east: (float) $data['east'],
            west: (float) $data['west']
        );
    }
}
