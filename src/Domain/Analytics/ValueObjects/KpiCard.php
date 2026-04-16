<?php

declare(strict_types=1);

namespace Src\Domain\Analytics\ValueObjects;

final readonly class KpiCard
{
    public function __construct(
        public string $label,
        public int|float|string $value,
        public string $trend, // 'up', 'down', 'neutral'
        public string $trendValue, // e.g., '+12.5%', '-3.2%'
        public string $icon, // Icon identifier
        public ?string $description = null
    ) {}

    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'value' => $this->value,
            'trend' => $this->trend,
            'trendValue' => $this->trendValue,
            'icon' => $this->icon,
            'description' => $this->description,
        ];
    }
}
