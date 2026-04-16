<?php

declare(strict_types=1);

namespace Src\Presentation\CustomProductManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\CustomProduct\Commands\CreateCustomProductCommand;
use Src\Application\CustomProduct\Commands\DeleteCustomProductCommand;
use Src\Application\CustomProduct\Commands\UpdateCustomProductCommand;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Presentation\CustomProductManagement\Requests\StoreCustomProductRequest;
use Src\Presentation\CustomProductManagement\Requests\UpdateCustomProductRequest;
use Src\Presentation\CustomProductManagement\Resources\CustomProductResource;

final class CustomProductController extends Controller
{
    public function __construct(
        private readonly CommandBusContract $commandBus,
        private readonly WorkspaceService $workspaceService,
    ) {}

    /**
     * Store a newly created custom product.
     */
    public function store(StoreCustomProductRequest $request): JsonResponse
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        if (! $activeWorkspace) {
            return response()->json([
                'message' => __('No active workspace. Please contact an administrator.'),
            ], 422);
        }

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = sprintf(
                '%s_%s.%s',
                $activeWorkspace->id,
                uniqid(),
                $image->getClientOriginalExtension()
            );
            $imagePath = $image->storeAs(
                'custom-products',
                $filename,
                'public'
            );
            // Prepend /storage/ for public URL access
            $imagePath = '/storage/'.$imagePath;
        }

        $command = new CreateCustomProductCommand(
            workspaceId: $activeWorkspace->id,
            createdBy: Auth::id(),
            name: $request->validated('name'),
            unitPrice: (float) $request->validated('unit_price'),
            uomId: (int) $request->validated('uom_id'),
            sku: $request->validated('sku'),
            description: $request->validated('description'),
            imagePath: $imagePath,
            attributes: $request->validated('attributes', []),
        );

        $customProduct = $this->commandBus->dispatch($command);
        $customProduct->load(['uom', 'attributeOptions.attribute']);

        return response()->json([
            'message' => __('Custom product created successfully.'),
            'data' => new CustomProductResource($customProduct),
        ], 201);
    }

    /**
     * Update the specified custom product.
     */
    public function update(UpdateCustomProductRequest $request, CustomProduct $customProduct): JsonResponse
    {
        $command = new UpdateCustomProductCommand(
            id: $customProduct->id,
            name: $request->validated('name'),
            unitPrice: (float) $request->validated('unit_price'),
            uomId: (int) $request->validated('uom_id'),
            sku: $request->validated('sku'),
            description: $request->validated('description'),
        );

        $customProduct = $this->commandBus->dispatch($command);
        $customProduct->load('uom');

        return response()->json([
            'message' => __('Custom product updated successfully.'),
            'data' => new CustomProductResource($customProduct),
        ]);
    }

    /**
     * Remove the specified custom product (soft delete by deactivating).
     */
    public function destroy(CustomProduct $customProduct): JsonResponse
    {
        // Check permission and workspace access
        $user = Auth::user();
        if (! $user?->can('custom-products.create') || ! $user?->hasWorkspaceAccess((int) $customProduct->workspace_id)) {
            abort(403);
        }

        $this->commandBus->dispatch(
            new DeleteCustomProductCommand($customProduct->id)
        );

        return response()->json([
            'message' => __('Custom product deleted successfully.'),
        ]);
    }

    /**
     * Get available units of measure.
     */
    public function unitOfMeasures(): JsonResponse
    {
        $uoms = UnitOfMeasure::query()
            ->active()
            ->orderBy('code')
            ->get()
            ->map(fn (UnitOfMeasure $uom) => [
                'id' => $uom->id,
                'code' => $uom->code,
                'symbol' => $uom->symbol,
                'name' => $uom->translations,
            ]);

        return response()->json(['data' => $uoms]);
    }
}
