<?php

namespace Src\Application\TermsPackages\Commands;

final readonly class CreateTermsPackageCommand
{
    public function __construct(
        public int $workspaceId,
        public string $name,
        public ?string $description,
        public int $paymentTermTypeId,
        public ?int $deliveryTermTypeId,
        public ?int $shippingMethodTypeId,
        public bool $isDefault = false
    ) {}
}
