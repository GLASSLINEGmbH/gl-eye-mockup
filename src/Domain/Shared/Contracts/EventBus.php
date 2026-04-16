<?php

declare(strict_types=1);

namespace Src\Domain\Shared\Contracts;

use Src\Domain\Shared\DomainEvent;

/**
 * Port for dispatching domain events.
 * Implementation should be in Infrastructure layer.
 */
interface EventBus
{
    /**
     * Dispatch a domain event.
     */
    public function dispatch(DomainEvent $event): void;
}
