<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Enums;

enum CollectionType: string
{
    case System = 'system';           // Product system collections (BAL-HYBRID, CORE)
    case Seasonal = 'seasonal';       // Seasonal collections
    case Promotional = 'promotional'; // Promotional campaigns
    case Bundle = 'bundle';           // Product bundles/kits
}
