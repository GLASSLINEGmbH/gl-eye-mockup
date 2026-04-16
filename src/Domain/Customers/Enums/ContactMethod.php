<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Enums;

enum ContactMethod: string
{
    case Email = 'email';
    case Phone = 'phone';
    case SMS = 'sms';
    case Mail = 'mail';
    case WhatsApp = 'whatsapp';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'Email',
            self::Phone => 'Phone',
            self::SMS => 'SMS',
            self::Mail => 'Mail',
            self::WhatsApp => 'WhatsApp',
        };
    }
}
