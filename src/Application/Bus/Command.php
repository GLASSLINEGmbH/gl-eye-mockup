<?php

declare(strict_types=1);

namespace Src\Application\Bus;

/**
 * Base command class for CQRS pattern.
 * All commands should extend this class.
 */
abstract readonly class Command {}
