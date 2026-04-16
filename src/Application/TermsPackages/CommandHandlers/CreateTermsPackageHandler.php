<?php

namespace Src\Application\TermsPackages\CommandHandlers;

use Src\Application\TermsPackages\Commands\CreateTermsPackageCommand;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface;

final readonly class CreateTermsPackageHandler
{
    public function __construct(
        private TermsPackageRepositoryInterface $repository
    ) {}

    public function handle(CreateTermsPackageCommand $command): TermsPackage
    {
        $package = new TermsPackage([
            'workspace_id' => $command->workspaceId,
            'name' => $command->name,
            'description' => $command->description,
            'payment_term_type_id' => $command->paymentTermTypeId,
            'delivery_term_type_id' => $command->deliveryTermTypeId,
            'shipping_method_type_id' => $command->shippingMethodTypeId,
            'is_default' => $command->isDefault,
        ]);

        $this->repository->save($package);

        if ($command->isDefault) {
            $package->setAsDefault();
        }

        return $package->fresh();
    }
}
