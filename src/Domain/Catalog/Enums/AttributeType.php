<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Enums;

enum AttributeType: string
{
    case String = 'string';
    case Number = 'number';
    case Boolean = 'boolean';
    case Enum = 'enum';
    case Range = 'range';
}
