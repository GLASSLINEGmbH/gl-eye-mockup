<?php

declare(strict_types=1);

namespace Src\Domain\Customers\ValueObjects;

final readonly class Address
{
    public function __construct(
        public string $street,
        public string $city,
        public string $postalCode,
        public ?string $state = null,
        public ?int $countryId = null
    ) {
        if (empty(trim($street))) {
            throw new \InvalidArgumentException('Street cannot be empty');
        }
        if (empty(trim($city))) {
            throw new \InvalidArgumentException('City cannot be empty');
        }
        if (empty(trim($postalCode))) {
            throw new \InvalidArgumentException('Postal code cannot be empty');
        }
    }

    public function toString(): string
    {
        $parts = array_filter([
            $this->street,
            $this->city,
            $this->state,
            $this->postalCode,
        ]);

        return implode(', ', $parts);
    }

    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'city' => $this->city,
            'postal_code' => $this->postalCode,
            'state' => $this->state,
            'country_id' => $this->countryId,
        ];
    }
}
