<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Exceptions;

final class UnauthorizedException extends \Exception
{
    public function __construct(
        string $ability,
        ?string $resource = null
    ) {
        $message = "Unauthorized to {$ability}";
        if ($resource) {
            $message .= " {$resource}";
        }

        parent::__construct($message, 403);
    }

    public static function forAction(string $action, string $resource): self
    {
        return new self($action, $resource);
    }
}
