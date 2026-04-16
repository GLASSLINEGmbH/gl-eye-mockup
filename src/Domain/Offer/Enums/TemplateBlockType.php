<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Enums;

enum TemplateBlockType: string
{
    case Text = 'text';
    case Image = 'image';
    case Table = 'table';
    case Legal = 'legal';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Text Block',
            self::Image => 'Image Block',
            self::Table => 'Table Block',
            self::Legal => 'Legal Block',
            self::Custom => 'Custom Block',
        };
    }
}
