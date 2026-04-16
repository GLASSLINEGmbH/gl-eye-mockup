<?php

declare(strict_types=1);

namespace Src\Domain\Shared\Contracts;

/**
 * Clock interface for time abstraction.
 * Allows for testable time-dependent code.
 */
interface Clock
{
    public function now(): \DateTimeImmutable;
}
