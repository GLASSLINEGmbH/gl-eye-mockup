<?php

declare(strict_types=1);

namespace Src\Application\Bus\Contracts;

use Src\Application\Bus\Command;

/**
 * Command bus contract for dispatching commands.
 */
interface CommandBusContract
{
    /**
     * Dispatch a command to its handler.
     */
    public function dispatch(Command $command): mixed;

    /**
     * Register command to handler mappings.
     *
     * @param  array<class-string<Command>, class-string>  $map
     */
    public function register(array $map): void;
}
