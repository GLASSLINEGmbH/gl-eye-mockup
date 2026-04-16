<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Enums;

enum CompatibilityType: string
{
    case Compatible = 'compatible';
    case Incompatible = 'incompatible';
    case Recommended = 'recommended';
    case Requires = 'requires';
}
