<?php

namespace Src\Application\TermsPackages\Commands;

final readonly class UpdateTermsPackageCommand
{
    public function __construct(
        public int $workspaceId,
        public int $id,
        public string $name,
        public ?string $description,
        public int $paymentTermTypeId,
        public ?int $deliveryTermTypeId,
        public ?int $shippingMethodTypeId,
        public bool $isDefault = false
    ) {}
}
