<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Enums;

enum CategoryType: string
{
    case GeneralCategory = 'general_category';  // Glasgeländer, Aluminiumgeländer, French Balcony, Glass Canopy, Point Fittings
    case ComponentType = 'component_type';      // support-profile, handrail, cover-profile, connection-element, etc.
}
