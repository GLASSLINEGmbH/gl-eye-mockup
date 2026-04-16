<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Exceptions;

use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;

/**
 * Exception thrown when a contact partner is not found.
 */
final class ContactPartnerNotFoundException extends \DomainException
{
    public function __construct(ContactPartnerId $contactPartnerId)
    {
        parent::__construct(
            "Contact partner with ID {$contactPartnerId->value()} not found."
        );
    }
}
