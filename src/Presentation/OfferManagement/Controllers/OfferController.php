<?php

declare(strict_types=1);

namespace Src\Presentation\OfferManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Presentation\OfferManagement\Resources\OfferResource;

final class OfferController extends Controller
{
    public function __construct(
        private readonly QueryBusContract $queryBus,
        private readonly CommandBusContract $commandBus,
        private readonly WorkspaceService $workspaceService,
    ) {}

    /**
     * Display a listing of offers.
     */
    public function index(Request $request): InertiaResponse
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        $query = new \Src\Application\Offer\Queries\GetAllOffersQuery(
            workspaceId: $activeWorkspace?->id,
            status: $request->input('status'),
            userId: auth()->id(),
            number: $request->input('number'),
            salesStage: $request->input('sales_stage'),
            sort: $request->input('sort', 'newest'),
            perPage: 25,
        );

        $offers = $this->queryBus->ask($query);

        // Summary KPI counts — unfiltered, same workspace/user scope
        $user = auth()->user();
        $baseQuery = \Src\Domain\Offer\Entities\Offer::query()
            ->where('workspace_id', $activeWorkspace?->id);

        if ($user && ! $user->can('offers.view-all') && ! $user->hasRole('Super Admin')) {
            $baseQuery->where('user_id', $user->id);
        }

        $summary = $baseQuery->selectRaw("
            COUNT(*) as total,
            COUNT(CASE WHEN status = 'draft' THEN 1 END) as draft,
            COUNT(CASE WHEN status = 'sent' THEN 1 END) as sent,
            AVG(CASE WHEN sales_stage IS NOT NULL THEN
                CASE sales_stage
                    WHEN 'budget_price_indication' THEN 5
                    WHEN 'offer_created_no_sales_context' THEN 20
                    WHEN 'general_contractor_has_order' THEN 40
                    WHEN 'executing_company_has_order_no_competition_info' THEN 50
                    WHEN 'executing_company_has_order_in_competition' THEN 60
                    WHEN 'verbal_order_commitment' THEN 80
                    WHEN 'written_order_received' THEN 100
                END
            END) as avg_stage_percentage
        ")->first();

        $offersData = OfferResource::collection($offers)->response()->getData(true);

        return Inertia::render('Offers/Index', [
            'offers' => $offersData,
            'summary' => [
                'total' => (int) ($summary->total ?? 0),
                'draft' => (int) ($summary->draft ?? 0),
                'sent' => (int) ($summary->sent ?? 0),
                'avg_stage_percentage' => $summary->avg_stage_percentage !== null
                    ? (int) round((float) $summary->avg_stage_percentage)
                    : null,
            ],
            'filters' => $request->only(['status', 'number', 'sales_stage', 'sort']),
        ]);
    }

    /**
     * Show the form for creating a new offer.
     * This is the entry point for the multi-step wizard.
     */
    public function create(Request $request): InertiaResponse
    {
        return $this->renderWizard($request);
    }

    public function edit(int $id, Request $request): InertiaResponse
    {
        return $this->renderWizard($request, $id);
    }

    private function renderWizard(Request $request, ?int $offerId = null): InertiaResponse
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        // Authorize access if editing existing offer
        if ($offerId) {
            $offerQuery = new \Src\Application\Offer\Queries\GetOfferDetailQuery($offerId);
            $existingOffer = $this->queryBus->ask($offerQuery);

            if ($existingOffer) {
                $this->authorize('update', $existingOffer);
            } else {
                abort(404, 'Offer not found');
            }
        }

        // Fetch all wizard data using dedicated query
        $query = new \Src\Application\Offer\Queries\GetOfferWizardInitialDataQuery(
            workspaceId: $activeWorkspace->id,
            offerId: $offerId,
            systemId: $request->input('system_id') ? (int) $request->input('system_id') : null,
            activeStep: (int) $request->input('step', 1)
        );

        $wizardData = $this->queryBus->ask($query);

        return Inertia::render('Offers/Create', $wizardData->toArray());
    }

    /**
     * Store a newly created offer.
     */
    public function store(Request $request)
    {
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();
        $offerId = $request->input('id');

        if ($offerId) {
            // Get existing offer for authorization
            $offerQuery = new \Src\Application\Offer\Queries\GetOfferDetailQuery((int) $offerId);
            $existingOffer = $this->queryBus->ask($offerQuery);

            if ($existingOffer) {
                $this->authorize('update', $existingOffer);
            }

            // Auto-generate title if customer selected but no title provided
            $title = $request->input('title');
            if (! $title && $request->input('customerId')) {
                $title = $this->generateOfferTitle(
                    $request->input('customerId'),
                    $request->input('systemId')
                );
            }

            // Partial Update via store (convenience for wizard)
            $command = new \Src\Application\Offer\Commands\UpdateOfferCommand(
                offerId: (int) $offerId,
                customerId: $request->input('customerId') ? (int) $request->input('customerId') : null,
                countryId: $request->input('countryId') ? (int) $request->input('countryId') : null,
                currencyId: $request->input('currencyId') ? (int) $request->input('currencyId') : null,
                priceListId: $request->input('priceListId') ? (int) $request->input('priceListId') : null,
                systemId: $request->input('systemId') ? (int) $request->input('systemId') : null,
                title: $title,
                salesStage: $request->input('sales_stage'),
                notes: $request->input('notes'),
                vatRate: $request->input('vatRate') !== null ? (float) $request->input('vatRate') : null,
                globalDiscount: $request->input('globalDiscount') !== null ? (float) $request->input('globalDiscount') : null,
                contactPartnerIds: $request->input('selectedPartnerIds'),
                paymentTermTypeId: $request->input('paymentTermTypeId') ? (int) $request->input('paymentTermTypeId') : null,
                deliveryTermTypeId: $request->input('deliveryTermTypeId') ? (int) $request->input('deliveryTermTypeId') : null,
                shippingMethodTypeId: $request->input('shippingMethodTypeId') ? (int) $request->input('shippingMethodTypeId') : null,
                packagingCost: $request->input('packagingCost') !== null ? (float) $request->input('packagingCost') : null,
                deliveryCost: $request->input('deliveryCost') !== null ? (float) $request->input('deliveryCost') : null,
                currentStep: (int) $request->input('current_step', 1)
            );

            try {
                $offer = $this->commandBus->dispatch($command);
            } catch (\DomainException $e) {
                return back()->withErrors(['sales_stage' => $e->getMessage()]);
            }

            // Save items if provided
            if ($request->has('items') && is_array($request->input('items'))) {
                $this->saveOfferItems($offer->id, $request->input('items'));
            }

            // If it's a real store (from summary), redirect to show
            if ($request->input('final_submit')) {
                return redirect()->route('offers.show', $offer->id)
                    ->with('success', __('Offer finalized successfully.'));
            }

            return back()->with('offer_id', $offer->id);
        }

        // Create new offer

        // Auto-generate title if customer selected but no title provided
        $title = $request->input('title');
        $customerId = $request->input('customer_id');
        $systemId = $request->input('system_id');

        if (! $title && $customerId) {
            $title = $this->generateOfferTitle((int) $customerId, $systemId ? (int) $systemId : null);
        }

        $command = new \Src\Application\Offer\Commands\CreateOfferCommand(
            workspaceId: $activeWorkspace->id,
            userId: (int) auth()->id(),
            countryId: $request->input('country_id') ? (int) $request->input('country_id') : $activeWorkspace->country_id,
            currencyId: $request->input('currency_id') ? (int) $request->input('currency_id') : $activeWorkspace->country->currency_id,
            customerId: $customerId ? (int) $customerId : null,
            priceListId: $request->input('price_list_id') ? (int) $request->input('price_list_id') : null,
            title: $title,
            salesStage: $request->input('sales_stage'),
            vatRate: (float) $request->input('vat_rate', 0.0),
            contactPartnerIds: $request->input('selectedPartnerIds')
        );

        try {
            $offer = $this->commandBus->dispatch($command);
        } catch (\DomainException $e) {
            return back()->withErrors(['sales_stage' => $e->getMessage()]);
        }

        // Update current step if provided
        if ($request->has('current_step')) {
            $stepCommand = new \Src\Application\Offer\Commands\UpdateOfferStepCommand(
                offerId: $offer->id,
                step: (int) $request->input('current_step')
            );
            $this->commandBus->dispatch($stepCommand);
        }

        return redirect()->route('offers.edit', $offer->id);
    }

    /**
     * Generate automatic offer title based on customer and system
     */
    private function generateOfferTitle(?int $customerId, ?int $systemId): ?string
    {
        if (! $customerId) {
            return null;
        }

        $customer = \Src\Domain\Customers\Entities\Customer::find($customerId);
        if (! $customer) {
            return null;
        }

        $system = $systemId ? \Src\Domain\Catalog\Entities\Collection::find($systemId) : null;

        $parts = [
            $customer->company_name ?? $customer->name,
            now()->format('Y-m-d'),
        ];

        if ($system) {
            $systemName = is_array($system->name)
                ? ($system->name['de'] ?? $system->name['en'] ?? '')
                : $system->name;
            if ($systemName) {
                $parts[] = $systemName;
            }
        }

        return implode(' - ', array_filter($parts));
    }

    /**
     * Save offer items
     */
    private function saveOfferItems(int $offerId, array $items): void
    {
        $offerQuery = new \Src\Application\Offer\Queries\GetOfferDetailQuery($offerId);
        $offer = $this->queryBus->ask($offerQuery);

        // Check if items actually changed to determine if we should unconfirm
        $itemsChanged = false;
        $existingItems = $offer->items;

        if (count($existingItems) !== count($items)) {
            $itemsChanged = true;
        } else {
            foreach ($items as $index => $item) {
                $existing = $existingItems[$index] ?? null;
                if (! $existing) {
                    $itemsChanged = true;
                    break;
                }

                // Check if item type (variant vs custom product) or values changed
                $existingVariantId = (int) ($existing->product_variant_id ?? 0);
                $newVariantId = (int) ($item['product_variant_id'] ?? 0);
                $existingCustomProductId = (int) ($existing->custom_product_id ?? 0);
                $newCustomProductId = (int) ($item['custom_product_id'] ?? 0);

                if (
                    $existingVariantId !== $newVariantId ||
                    $existingCustomProductId !== $newCustomProductId ||
                    (float) $existing->quantity !== (float) ($item['quantity'] ?? 0) ||
                    (isset($item['discount']) && (float) $existing->discount !== (float) $item['discount']) ||
                    ($item['delivery_length'] ?? null) !== $existing->delivery_length
                ) {
                    $itemsChanged = true;
                    break;
                }
            }
        }

        if ($itemsChanged && $offer->pdf_preview_confirmed_at !== null) {
            $offer->update([
                'pdf_preview_confirmed_at' => null,
                'confirmed_by' => null,
            ]);
        }

        // Clear existing items first to prevent duplicates
        foreach ($existingItems as $existingItem) {
            $command = new \Src\Application\Offer\Commands\RemoveOfferItemCommand($existingItem->id);
            $this->commandBus->dispatch($command);
        }

        // Add new items
        foreach ($items as $item) {
            // Check if this is a custom product or a catalog variant
            if (isset($item['custom_product_id'])) {
                // Handle custom product
                $command = new \Src\Application\Offer\Commands\AddCustomProductToOfferCommand(
                    offerId: $offerId,
                    customProductId: (int) $item['custom_product_id'],
                    quantity: (float) ($item['quantity'] ?? 1),
                    discount: isset($item['discount']) ? (float) $item['discount'] : null,
                    deliveryLength: $item['delivery_length'] ?? null,
                );
            } elseif (isset($item['product_variant_id'])) {
                // Handle catalog variant (existing logic)
                $command = new \Src\Application\Offer\Commands\AddOfferItemCommand(
                    offerId: $offerId,
                    productVariantId: (int) $item['product_variant_id'],
                    quantity: (float) ($item['quantity'] ?? 1),
                    name: $item['name'] ?? null,
                    uom: $item['uom'] ?? null,
                    discount: isset($item['discount']) ? (float) $item['discount'] : null,
                    deliveryLength: $item['delivery_length'] ?? null,
                    variantAttributes: $item['variant_attributes'] ?? null
                );
            } else {
                // Skip items without a valid product reference
                continue;
            }

            $this->commandBus->dispatch($command);
        }

        // Recalculate totals after all items are added
        // This ensures subtotal, discounts, VAT, and final total are correct
        $offer->refresh(); // Reload to get fresh items
        $offer->calculateTotals();
        $offer->save();
    }

    public function updateStep(int $id, Request $request)
    {
        $offerQuery = new \Src\Application\Offer\Queries\GetOfferDetailQuery($id);
        $offer = $this->queryBus->ask($offerQuery);

        if ($offer) {
            $this->authorize('update', $offer);
        }

        $command = new \Src\Application\Offer\Commands\UpdateOfferStepCommand(
            offerId: $id,
            step: (int) $request->input('step')
        );
        try {
            $this->commandBus->dispatch($command);
        } catch (\DomainException $e) {
            return back()->withErrors(['sales_stage' => $e->getMessage()]);
        }

        return back()->with('success', 'Step updated successfully');
    }

    /**
     * Display the specified offer.
     */
    public function show(int $id): InertiaResponse
    {
        $query = new \Src\Application\Offer\Queries\GetOfferDetailQuery($id);
        $offer = $this->queryBus->ask($query);

        if (! $offer) {
            abort(404);
        }

        // Authorize workspace access
        $this->authorize('view', $offer);

        return Inertia::render('Offers/Show', [
            'offer' => (new OfferResource($offer))->resolve(),
            'salesStageOptions' => OfferSalesStage::options(),
        ]);
    }

    public function confirm(int $id)
    {
        $offer = \Src\Domain\Offer\Entities\Offer::findOrFail($id);

        // Authorize workspace access
        $this->authorize('update', $offer);

        if (! $offer->canBeEdited()) {
            abort(400, 'Offer cannot be confirmed.');
        }

        try {
            $offer->validateConfirmation();
        } catch (\DomainException $e) {
            abort(400, $e->getMessage());
        }

        $offer->update([
            'pdf_preview_confirmed_at' => now(),
            'confirmed_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', __('offers.messages.confirmedSuccessfully'));
    }

    public function unconfirm(int $id)
    {
        $offer = \Src\Domain\Offer\Entities\Offer::findOrFail($id);

        // Authorize workspace access
        $this->authorize('update', $offer);

        if (! $offer->canBeEdited()) {
            abort(400, 'Offer cannot be unconfirmed.');
        }

        $offer->update([
            'pdf_preview_confirmed_at' => null,
            'confirmed_by' => null,
        ]);

        return redirect()->back()->with('success', __('offers.messages.unconfirmedSuccessfully'));
    }

    public function send(int $id, Request $request, \Src\Application\Offer\Commands\SendOfferCommand $sendCommand)
    {
        $offer = \Src\Domain\Offer\Entities\Offer::findOrFail($id);
        $this->authorize('update', $offer);

        $validated = $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string',
            'body' => 'required|string',
            'cc' => 'nullable|array',
            'cc.*' => 'email',
            'bcc' => 'nullable|array',
            'bcc.*' => 'email',
        ]);

        $sendCommand->execute(
            offerId: $id,
            toEmail: $validated['to'],
            subject: $validated['subject'],
            body: $validated['body'],
            cc: $validated['cc'] ?? [],
            bcc: $validated['bcc'] ?? [],
            userId: auth()->id()
        );

        return back()->with('success', __('Offer sent successfully.'));
    }

    public function updateSalesStage(int $id, Request $request)
    {
        $offer = \Src\Domain\Offer\Entities\Offer::findOrFail($id);
        $this->authorize('update', $offer);

        $validated = $request->validate([
            'sales_stage' => ['required', 'string', 'in:'.implode(',', array_column(OfferSalesStage::cases(), 'value'))],
        ]);

        $command = new \Src\Application\Offer\Commands\UpdateOfferCommand(
            offerId: $offer->id,
            salesStage: $validated['sales_stage'],
        );

        $this->commandBus->dispatch($command);

        return back()->with('success', __('Sales stage updated successfully.'));
    }
}
