<?php

declare(strict_types=1);

namespace Src\Application\Customers\Data;

use Spatie\LaravelData\Data;

final class CustomerData extends Data
{
    public function __construct(
        public int $id,
        public int $workspaceId,
        public string $email,
        public ?string $name,
        public ?string $company,
        public ?string $salutation,
        public ?string $phone,
        public ?string $mobile,
        public ?string $fax,
        public ?string $website,
        public ?string $taxNumber,
        public ?string $vatNumber,
        public ?string $vatIdNumber,
        public ?int $customerTypeId,
        public ?int $industryId,
        public ?int $countryId,
        public ?string $notes,
        public ?string $message,
        public string $status,
        public string $displayName,
        public string $fullName,
        public ?string $createdAt,
        public ?string $updatedAt
    ) {}
}
