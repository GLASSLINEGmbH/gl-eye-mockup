<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Enums;

enum MapShape: string
{
    case Circle = 'circle';
    case Triangle = 'triangle';
    case Square = 'square';
    case Hexagon = 'hexagon';
}
