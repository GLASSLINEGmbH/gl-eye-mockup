<?php

namespace Src\Application\TermsPackages\CommandHandlers;

use Src\Application\TermsPackages\Commands\UpdateTermsPackageCommand;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface;

final readonly class UpdateTermsPackageHandler
{
    public function __construct(
        private TermsPackageRepositoryInterface $repository
    ) {}

    public function handle(UpdateTermsPackageCommand $command): TermsPackage
    {
        $package = $this->repository->findById($command->id);

        if (! $package || $package->workspace_id !== $command->workspaceId) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Terms package not found');
        }

        $package->fill([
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
