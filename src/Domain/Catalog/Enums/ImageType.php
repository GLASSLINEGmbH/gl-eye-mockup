<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Enums;

enum ImageType: string
{
    case Main = 'main';
    case Gallery = 'gallery';
    case View360 = '360_view';
    case Technical = 'technical';
    case Thumbnail = 'thumbnail';
}
