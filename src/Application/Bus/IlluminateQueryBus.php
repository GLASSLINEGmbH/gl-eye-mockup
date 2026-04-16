<?php

declare(strict_types=1);

namespace Src\Application\Bus;

use Illuminate\Bus\Dispatcher;
use Src\Application\Bus\Contracts\QueryBusContract;

/**
 * Illuminate implementation of the query bus.
 */
final class IlluminateQueryBus implements QueryBusContract
{
    public function __construct(
        private readonly Dispatcher $bus,
    ) {}

    public function ask(Query $query): mixed
    {
        return $this->bus->dispatch($query);
    }

    public function register(array $map): void
    {
        $this->bus->map($map);
    }
}
