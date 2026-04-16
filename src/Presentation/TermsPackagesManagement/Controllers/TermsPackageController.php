<?php

namespace Src\Presentation\TermsPackagesManagement\Controllers;

use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Src\Application\TermsPackages\CommandHandlers\CreateTermsPackageHandler;
use Src\Application\TermsPackages\CommandHandlers\DeleteTermsPackageHandler;
use Src\Application\TermsPackages\CommandHandlers\UpdateTermsPackageHandler;
use Src\Application\TermsPackages\Commands\CreateTermsPackageCommand;
use Src\Application\TermsPackages\Commands\DeleteTermsPackageCommand;
use Src\Application\TermsPackages\Commands\UpdateTermsPackageCommand;
use Src\Application\TermsPackages\Queries\GetTermsPackagesInitialDataQuery;
use Src\Application\TermsPackages\QueryHandlers\GetTermsPackagesInitialDataHandler;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface;
use Src\Presentation\TermsPackagesManagement\Requests\StoreTermsPackageRequest;
use Src\Presentation\TermsPackagesManagement\Requests\UpdateTermsPackageRequest;
use Src\Presentation\TermsPackagesManagement\Resources\TermsPackageResource;

class TermsPackageController
{
    public function __construct(
        private TermsPackageRepositoryInterface $repository,
        private CreateTermsPackageHandler $createHandler,
        private UpdateTermsPackageHandler $updateHandler,
        private DeleteTermsPackageHandler $deleteHandler,
        private GetTermsPackagesInitialDataHandler $initialDataHandler,
        private WorkspaceService $workspaceService
    ) {}

    public function index(): InertiaResponse
    {
        $workspaceId = $this->workspaceService->getActiveWorkspace()->id;
        $query = new GetTermsPackagesInitialDataQuery($workspaceId);
        $data = $this->initialDataHandler->handle($query);

        return Inertia::render('TermsPackages/Index', [
            'packages' => $data->packages,
            'paymentTerms' => $data->paymentTerms,
            'deliveryTerms' => $data->deliveryTerms,
            'shippingMethods' => $data->shippingMethods,
        ]);
    }

    public function store(StoreTermsPackageRequest $request)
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

        if ($request->wantsJson()) {
            // Eager load relationships for JSON response
            $package->load(['paymentTermType', 'deliveryTermType', 'shippingMethodType']);

            return response()->json([
                'success' => true,
                'item' => new TermsPackageResource($package),
            ]);
        }

        return back()->with('success', 'Terms package created successfully');
    }

    public function update(UpdateTermsPackageRequest $request, int $id)
    {
        $workspaceId = $this->workspaceService->getActiveWorkspace()->id;

        $command = new UpdateTermsPackageCommand(
            workspaceId: $workspaceId,
            id: $id,
            name: $request->input('name'),
            description: $request->input('description'),
            paymentTermTypeId: $request->input('payment_term_type_id'),
            deliveryTermTypeId: $request->input('delivery_term_type_id'),
            shippingMethodTypeId: $request->input('shipping_method_type_id'),
            isDefault: $request->boolean('is_default', false)
        );

        $package = $this->updateHandler->handle($command);

        if ($request->wantsJson()) {
            // Eager load relationships for JSON response
            $package->load(['paymentTermType', 'deliveryTermType', 'shippingMethodType']);

            return response()->json([
                'success' => true,
                'item' => new TermsPackageResource($package),
            ]);
        }

        return back()->with('success', 'Terms package updated successfully');
    }

    public function destroy(int $id)
    {
        $workspaceId = $this->workspaceService->getActiveWorkspace()->id;

        $command = new DeleteTermsPackageCommand(
            workspaceId: $workspaceId,
            id: $id
        );
        $this->deleteHandler->handle($command);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Terms package deleted successfully');
    }
}
