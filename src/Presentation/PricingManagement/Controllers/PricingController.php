<?php

declare(strict_types=1);

namespace Src\Presentation\PricingManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Src\Application\Pricing\Services\PricingService;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Presentation\PricingManagement\Requests\StorePriceListRequest;
use Src\Presentation\PricingManagement\Requests\UpdatePriceListRequest;

class PricingController extends Controller
{
    public function __construct(
        private readonly PricingService $pricingService,
        private readonly \Src\Application\Catalog\Services\CatalogBrowsingService $catalogService,
    ) {}

    /**
     * Display a listing of price lists.
     */
    public function index(): Response
    {
        $priceLists = $this->pricingService->getAllPriceLists();

        return Inertia::render('Pricing/Index', [
            'priceLists' => $priceLists,
        ]);
    }

    /**
     * Display the specified price list with all prices.
     */
    public function show(Request $request, int $id): Response
    {
        $priceList = $this->pricingService->getPriceListDetail(
            priceListId: $id,
            systemId: $request->integer('system_id', null),
            categoryId: $request->integer('category_id', null),
            page: $request->integer('page', 1),
            perPage: $request->integer('per_page', 50),
        );

        // Get all general categories to get their systems
        $generalCategories = $this->catalogService->getGeneralCategories();

        // Collect all systems from all general categories
        $systems = collect();
        foreach ($generalCategories as $genCat) {
            $systems = $systems->merge(
                $this->catalogService->getSystems($genCat->id)
            );
        }

        // Get all component types (categories) with price counts for this price list
        $categories = collect();
        $priceCountsByCategory = \Src\Domain\Pricing\Entities\Price::where('price_list_id', $id)
            ->join('product_variants', 'prices.variant_id', '=', 'product_variants.id')
            ->join('category_product', 'product_variants.product_id', '=', 'category_product.product_id')
            ->selectRaw('category_product.category_id, COUNT(DISTINCT prices.id) as prices_count')
            ->groupBy('category_product.category_id')
            ->pluck('prices_count', 'category_id');

        // Identify the "Additional Items" system (collection 13)
        $additionalItemsSystemId = 13;
        $customProductsCount = $priceList->workspace->id
            ? \Src\Domain\CustomProduct\Entities\CustomProduct::where('workspace_id', $priceList->workspace->id)->count()
            : 0;

        foreach ($systems as $system) {
            $componentTypes = $this->catalogService->getComponentTypes($system->id);
            foreach ($componentTypes as $compType) {
                // For "Additional Items" categories, use the custom products count
                $count = $system->id === $additionalItemsSystemId
                    ? $customProductsCount
                    : ($priceCountsByCategory[$compType->id] ?? 0);

                $categories->push([
                    'id' => $compType->id,
                    'name' => $compType->name,
                    'system_id' => $system->id,
                    'products_count' => $count,
                ]);
            }
        }

        return Inertia::render('Pricing/Show', [
            'priceList' => $priceList,
            'systems' => $systems->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'code' => $s->code ?? null,
            ])->values(),
            'categories' => $categories->values(),
            'filters' => [
                'system_id' => $request->integer('system_id', null),
                'category_id' => $request->integer('category_id', null),
            ],
            'canEditMinimumPrice' => $request->user()->hasAnyRole(['Super Admin', 'Price Manager']),
            'additionalItemsSystemId' => $additionalItemsSystemId,
        ]);
    }

    /**
     * Update a price.
     */
    public function updatePrice(Request $request, int $priceListId, int $priceId): RedirectResponse
    {
        $request->validate([
            'amount' => ['nullable', 'numeric', 'min:0'],
            'minimum_price' => ['nullable', 'numeric', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        // Check minimum price permission
        if ($request->has('minimum_price') && ! $request->user()->hasAnyRole(['Super Admin', 'Price Manager'])) {
            abort(403, 'You do not have permission to edit minimum prices.');
        }

        $this->pricingService->updatePrice(
            priceId: $priceId,
            amount: $request->has('amount') ? (float) $request->input('amount') : null,
            minimumPrice: $request->has('minimum_price') ? (float) $request->input('minimum_price') : null,
            active: $request->has('active') ? (bool) $request->input('active') : null,
        );

        return back()->with('success', __('pricing.priceUpdated'));
    }

    /**
     * Update a custom product price.
     */
    public function updateCustomProductPrice(Request $request, int $priceListId, int $customProductId): RedirectResponse
    {
        $request->validate([
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'minimum_price' => ['nullable', 'numeric', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        // Check minimum price permission
        if ($request->has('minimum_price') && ! $request->user()->hasAnyRole(['Super Admin', 'Price Manager'])) {
            abort(403, 'You do not have permission to edit minimum prices.');
        }

        $this->pricingService->updateCustomProductPrice(
            customProductId: $customProductId,
            unitPrice: $request->has('unit_price') ? (float) $request->input('unit_price') : null,
            minimumPrice: $request->has('minimum_price') ? (float) $request->input('minimum_price') : null,
            active: $request->has('active') ? (bool) $request->input('active') : null,
        );

        return back()->with('success', __('pricing.priceUpdated'));
    }

    /**
     * Show the form for creating a new price list.
     */
    public function create(): Response
    {
        $workspaces = Workspace::with('country')
            ->orderBy('name')
            ->get()
            ->map(fn ($w) => [
                'id' => $w->id,
                'name' => $w->name,
                'country_code' => $w->country->code ?? 'N/A',
            ]);

        return Inertia::render('Pricing/Create', [
            'workspaces' => $workspaces,
        ]);
    }

    /**
     * Store a newly created price list.
     */
    public function store(StorePriceListRequest $request): RedirectResponse
    {
        $priceList = $this->pricingService->createPriceList(
            workspaceId: $request->integer('workspace_id'),
            name: $request->string('name')->toString(),
            currency: $request->string('currency')->toString(),
            isDefault: $request->boolean('is_default', false),
            active: $request->boolean('active', true),
        );

        return redirect()->route('pricing.show', $priceList->id)
            ->with('success', __('pricing.priceListCreated'));
    }

    /**
     * Show the form for editing the specified price list.
     */
    public function edit(int $id): Response
    {
        $priceList = $this->pricingService->getPriceListDetail($id);

        $workspaces = Workspace::with('country')
            ->orderBy('name')
            ->get()
            ->map(fn ($w) => [
                'id' => $w->id,
                'name' => $w->name,
                'country_code' => $w->country->code ?? 'N/A',
            ]);

        return Inertia::render('Pricing/Edit', [
            'priceList' => $priceList,
            'workspaces' => $workspaces,
        ]);
    }

    /**
     * Update the specified price list.
     */
    public function update(UpdatePriceListRequest $request, int $id): RedirectResponse
    {
        $priceList = $this->pricingService->updatePriceList(
            priceListId: $id,
            workspaceId: $request->integer('workspace_id'),
            name: $request->string('name')->toString(),
            currency: $request->string('currency')->toString(),
            isDefault: $request->boolean('is_default'),
            active: $request->boolean('active'),
        );

        return redirect()->route('pricing.show', $priceList->id)
            ->with('success', __('pricing.priceListUpdated'));
    }

    /**
     * Remove the specified price list.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->pricingService->deletePriceList($id);

        return redirect()->route('pricing.index')
            ->with('success', __('pricing.priceListDeleted'));
    }
}
