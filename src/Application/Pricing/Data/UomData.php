<?php

declare(strict_types=1);

namespace Src\Application\Pricing\Data;

use Spatie\LaravelData\Data;

final class UomData extends Data
{
    public function __construct(
        public int $id,
        public string $code,
        public ?string $name,
    ) {}
}
