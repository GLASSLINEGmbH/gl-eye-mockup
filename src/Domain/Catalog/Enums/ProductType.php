<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Enums;

enum ProductType: string
{
    case Component = 'component';              // support-profile, handrail, cover-profile, connection-element
    case Accessory = 'accessory';              // installation-accessory, handrail-accessory, glass-installation-kit
    case SurfaceFinish = 'surface_finish';     // surface-finish-addon
}
