<?php

namespace Src\Application\TermsPackages\CommandHandlers;

use Src\Application\TermsPackages\Commands\DeleteTermsPackageCommand;
use Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface;

final readonly class DeleteTermsPackageHandler
{
    public function __construct(
        private TermsPackageRepositoryInterface $repository
    ) {}

    public function handle(DeleteTermsPackageCommand $command): void
    {
        $package = $this->repository->findById($command->id);

        if (! $package || $package->workspace_id !== $command->workspaceId) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Terms package not found');
        }

        $this->repository->delete($package);
    }
}
