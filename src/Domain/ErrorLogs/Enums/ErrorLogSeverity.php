<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Enums;

enum ErrorLogSeverity: string
{
    case Emergency = 'emergency';
    case Alert = 'alert';
    case Critical = 'critical';
    case Error = 'error';
    case Warning = 'warning';
    case Notice = 'notice';
    case Info = 'info';
    case Debug = 'debug';

    /**
     * Get color for UI display.
     */
    public function color(): string
    {
        return match ($this) {
            self::Emergency, self::Alert => 'red',
            self::Critical => 'orange',
            self::Error => 'yellow',
            self::Warning => 'amber',
            self::Notice => 'blue',
            self::Info => 'gray',
            self::Debug => 'slate',
        };
    }

    /**
     * Get badge variant for UI display.
     */
    public function badgeVariant(): string
    {
        return match ($this) {
            self::Emergency, self::Alert, self::Critical => 'destructive',
            self::Error => 'warning',
            self::Warning => 'outline',
            default => 'secondary',
        };
    }

    /**
     * Get icon name for UI display.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Emergency, self::Alert => 'alert-octagon',
            self::Critical => 'alert-triangle',
            self::Error => 'x-circle',
            self::Warning => 'alert-circle',
            self::Notice => 'info',
            self::Info => 'message-circle',
            self::Debug => 'bug',
        };
    }

    /**
     * Get severity from Monolog level.
     */
    public static function fromMonologLevel(int $level): self
    {
        return match ($level) {
            600 => self::Emergency,
            550 => self::Alert,
            500 => self::Critical,
            400 => self::Error,
            300 => self::Warning,
            250 => self::Notice,
            200 => self::Info,
            100 => self::Debug,
            default => self::Error,
        };
    }
}
