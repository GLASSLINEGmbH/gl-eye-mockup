<?php

declare(strict_types=1);

namespace Src\Presentation\TermsPackagesManagement\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Src\Application\TermsPackages\CommandHandlers\CreateTermsPackageHandler;
use Src\Application\TermsPackages\CommandHandlers\DeleteTermsPackageHandler;
use Src\Application\TermsPackages\CommandHandlers\UpdateTermsPackageHandler;
use Src\Application\TermsPackages\Commands\CreateTermsPackageCommand;
use Src\Application\TermsPackages\Commands\DeleteTermsPackageCommand;
use Src\Application\TermsPackages\Commands\UpdateTermsPackageCommand;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Presentation\TermsPackagesManagement\Requests\StoreTermsPackageRequest;
use Src\Presentation\TermsPackagesManagement\Requests\UpdateTermsPackageRequest;
use Src\Presentation\TermsPackagesManagement\Resources\TermsPackageResource;

class TermsPackageApiController
{
    public function __construct(
        private CreateTermsPackageHandler $createHandler,
        private UpdateTermsPackageHandler $updateHandler,
        private DeleteTermsPackageHandler $deleteHandler,
        private WorkspaceService $workspaceService
    ) {}

    public function store(StoreTermsPackageRequest $request): JsonResponse
    {
        $workspaceId = $this->workspaceService->getActiveWorkspace()->id;

        $command = new CreateTermsPackageCommand(
            workspaceId: $workspaceId,
            name: $request->input('name'),
            description: $request->input('description'),
            paymentTermTypeId: $request->input('payment_term_type_id'),
            deliveryTermTypeId: $request->input('delivery_term_type_id'),
            shippingMethodTypeId: $request->input('shipping_method_type_id'),
            isDefault: $request->boolean('is_default', false)
        );

        $package = $this->createHandler->handle($command);
        $package->load(['paymentTermType', 'deliveryTermType', 'shippingMethodType']);

        return response()->json([
            'success' => true,
            'item' => new TermsPackageResource($package),
        ]);
    }

    public function update(UpdateTermsPackageRequest $request, int $id): JsonResponse
    {
        $command = new UpdateTermsPackageCommand(
            id: $id,
            workspaceId: $this->workspaceService->getActiveWorkspace()->id,
            name: $request->input('name'),
            description: $request->input('description'),
            paymentTermTypeId: $request->input('payment_term_type_id'),
            deliveryTermTypeId: $request->input('delivery_term_type_id'),
            shippingMethodTypeId: $request->input('shipping_method_type_id'),
            isDefault: $request->boolean('is_default', false)
        );

        $package = $this->updateHandler->handle($command);
        $package->load(['paymentTermType', 'deliveryTermType', 'shippingMethodType']);

        return response()->json([
            'success' => true,
            'item' => new TermsPackageResource($package),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $command = new DeleteTermsPackageCommand(
            workspaceId: $this->workspaceService->getActiveWorkspace()->id,
            id: $id
        );
        $this->deleteHandler->handle($command);

        return response()->json(['success' => true]);
    }
}
