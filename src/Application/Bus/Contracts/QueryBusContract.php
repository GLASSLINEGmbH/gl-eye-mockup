<?php

declare(strict_types=1);

namespace Src\Application\Bus\Contracts;

use Src\Application\Bus\Query;

/**
 * Query bus contract for dispatching queries.
 */
interface QueryBusContract
{
    /**
     * Ask a query and get the result.
     */
    public function ask(Query $query): mixed;

    /**
     * Register query to handler mappings.
     *
     * @param  array<class-string<Query>, class-string>  $map
     */
    public function register(array $map): void;
}
