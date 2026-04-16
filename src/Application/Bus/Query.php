<?php

declare(strict_types=1);

namespace Src\Application\Bus;

/**
 * Base query class for CQRS pattern.
 * All queries should extend this class.
 */
abstract readonly class Query {}
