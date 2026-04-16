<?php

declare(strict_types=1);

namespace Src\Presentation\ReferenceDataManagement\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\TermsPackages\Services\TermsPackagesService;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\Customers\Entities\ShippingMethodType;

class ReferenceDataApiController
{
    public function __construct(
        private TermsPackagesService $termsPackagesService,
        private WorkspaceService $workspaceService
    ) {}

    private const TYPE_MODELS = [
        'payment-terms' => PaymentTermType::class,
        'delivery-terms' => DeliveryTermType::class,
        'shipping-methods' => ShippingMethodType::class,
    ];

    public function store(Request $request, string $type): JsonResponse
    {
        try {
            $modelClass = $this->getModelClass($type);

            $validated = $request->validate($this->getValidationRules($type));
            $validated['sort_order'] = $modelClass::max('sort_order') + 1;

            $item = $modelClass::create($validated);

            // Associate with workspace default package
            $workspace = $this->workspaceService->getActiveWorkspace();
            $package = $this->termsPackagesService->getDefaultForWorkspace($workspace->id);

            if ($package) {
                match ($type) {
                    'payment-terms' => $package->paymentOptions()->attach($item->id, ['is_default' => false]),
                    'delivery-terms' => $package->deliveryOptions()->attach($item->id, ['is_default' => false]),
                    'shipping-methods' => $package->shippingMethodOptions()->attach($item->id, ['is_default' => false]),
                };
            }

            return response()->json(['success' => true, 'item' => $item]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    public function update(Request $request, string $type, int $id): JsonResponse
    {
        try {
            $modelClass = $this->getModelClass($type);
            $item = $modelClass::findOrFail($id);

            $validated = $request->validate($this->getValidationRules($type, $id));
            $item->update($validated);

            return response()->json(['success' => true, 'item' => $item]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    public function destroy(string $type, int $id): JsonResponse
    {
        try {
            $modelClass = $this->getModelClass($type);
            $item = $modelClass::findOrFail($id);
            $item->delete();

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function getModelClass(string $type): string
    {
        if (! isset(self::TYPE_MODELS[$type])) {
            abort(404, 'Invalid reference data type');
        }

        return self::TYPE_MODELS[$type];
    }

    private function getValidationRules(string $type, ?int $id = null): array
    {
        $table = match ($type) {
            'payment-terms' => 'payment_term_types',
            'delivery-terms' => 'delivery_term_types',
            'shipping-methods' => 'shipping_method_types',
        };

        $codeRule = 'required|string|max:50'; // Relieved unique constraint for workspace scoping

        $rules = [
            'code' => $codeRule,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ];

        if ($type === 'payment-terms') {
            $rules['days'] = 'required|integer|min:0';
        }

        return $rules;
    }
}
