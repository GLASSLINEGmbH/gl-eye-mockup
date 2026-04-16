<?php

declare(strict_types=1);

namespace Src\Application\Bus;

use Illuminate\Bus\Dispatcher;
use Src\Application\Bus\Contracts\CommandBusContract;

/**
 * Illuminate implementation of the command bus.
 */
final class IlluminateCommandBus implements CommandBusContract
{
    public function __construct(
        private readonly Dispatcher $bus,
    ) {}

    public function dispatch(Command $command): mixed
    {
        return $this->bus->dispatch($command);
    }

    public function register(array $map): void
    {
        $this->bus->map($map);
    }
}
