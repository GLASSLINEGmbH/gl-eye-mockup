<?php

declare(strict_types=1);

namespace Src\Presentation\CustomersManagement\Controllers;

use Illuminate\Http\RedirectResponse;
use Src\Domain\Customers\Enums\CustomerStatus;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Customers\Commands\CreateCustomer\CreateCustomerCommand;
use Src\Application\Customers\Commands\UpdateCustomer\UpdateCustomerCommand;
use Src\Application\Customers\Queries\GetCustomerDetails\GetCustomerDetailsQuery;
use Src\Application\Customers\Queries\GetCustomerInitialData\GetCustomerInitialDataQuery;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Application\Customers\Services\CustomerService;
use Src\Presentation\CustomersManagement\Requests\StoreCustomerRequest;
use Src\Presentation\CustomersManagement\Requests\UpdateCustomerRequest;
use Src\Presentation\CustomersManagement\Resources\CustomerResource;

class CustomerController
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly QueryBusContract $queryBus,
    ) {}

    public function index(\Illuminate\Http\Request $request): Response
    {
        $user = Auth::user();
        $workspaceId = $user ? ($user->current_workspace_id ?? 1) : 1;
        $workspace = \Src\Domain\Workspace\Entities\Workspace::find($workspaceId);
        $workspaceCountryId = $workspace?->country_id;

        // Restriction Logic: Match Map Behavior
        // If not Admin, restrict to Assigned + Territory Customers
        $isAdmin = $user->hasAnyRole(['Super Admin', 'Admin']);
        $restrictToUserId = $isAdmin ? null : $user->id;

        $query = new ListCustomersQuery(
            workspaceId: $workspaceId,
            customerTypeId: $request->integer('customer_type') ?: null,
            industryId: $request->integer('industry') ?: null,
            status: $request->string('status')->toString() ?: null,
            search: $request->string('search')->toString() ?: null,
            perPage: $request->integer('per_page', 25),
            page: $request->integer('page', 1),
            sortField: $request->string('sort', 'created_at')->toString(),
            sortDirection: $request->string('direction', 'desc')->toString(),
            trashed: $request->string('trashed')->toString() ?: null,
            mapColor: $request->string('map_color')->toString() ?: null,
            countryId: $workspaceCountryId,
            regionId: $request->integer('region') ?: null,
            restrictToUserId: $restrictToUserId,
        );

        $result = $this->queryBus->ask($query);
        $customers = $result['customers'];
        $stats = $result['stats'];

        $initialData = $this->queryBus->ask(new GetCustomerInitialDataQuery($workspaceId));

        return Inertia::render('Customers/Index', [
            'customers' => [
                'data' => CustomerResource::collection($customers)->toArray($request),
            ],
            'meta' => [
                'total' => $customers->total(),
                'per_page' => $customers->perPage(),
                'current_page' => $customers->currentPage(),
                'last_page' => $customers->lastPage(),
                'from' => $customers->firstItem() ?? 0,
                'to' => $customers->lastItem() ?? 0,
            ],
            'filters' => [
                'search' => $request->input('search', ''),
                'customer_type' => $request->input('customer_type', ''),
                'industry' => $request->input('industry', ''),
                'status' => $request->input('status', ''),
                'workspace_id' => $request->input('workspace_id', ''),
                'per_page' => $request->input('per_page', '25'),
                'trashed' => $request->input('trashed', ''),
                'map_color' => $request->input('map_color', ''),
                'region' => $request->input('region', ''),
            ],
            'availableCustomerTypes' => $initialData['availableCustomerTypes'],
            'availableIndustries' => $initialData['availableIndustries'],
            'availableCountries' => $initialData['availableCountries'],
            'availablePaymentTerms' => $initialData['availablePaymentTerms'],
            'availableDeliveryTerms' => $initialData['availableDeliveryTerms'],
            'availableShippingMethods' => $initialData['availableShippingMethods'],
            'termsPackages' => $initialData['termsPackages'],
            'users' => $initialData['users'],
            'workspaceCountryId' => $workspaceCountryId,
            'stats' => $stats,
        ]);
    }

    public function create(): Response
    {
        $user = Auth::user();
        $workspaceId = $user ? ($user->current_workspace_id ?? 1) : 1;

        $initialData = $this->queryBus->ask(new GetCustomerInitialDataQuery($workspaceId));
        $workspace = \Src\Domain\Workspace\Entities\Workspace::find($workspaceId);

        return Inertia::render('Customers/Create', [
            ...$initialData,
            'workspaceCountryId' => $workspace?->country_id,
        ]);
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        \Illuminate\Support\Facades\Log::info('Customer Store Request', $request->all());
        $user = Auth::user();
        $workspaceId = $user ? ($user->current_workspace_id ?? 1) : 1;

        $command = new CreateCustomerCommand(
            workspaceId: $workspaceId,
            email: $request->input('email'),
            name: $request->input('name'),
            company: $request->input('company'),
            salutation: $request->input('salutation'),
            phone: $request->input('phone'),
            mobile: $request->input('mobile'),
            fax: $request->input('fax'),
            website: $request->input('website'),
            taxNumber: $request->input('tax_number'),
            vatNumber: $request->input('vat_number'),
            vatIdNumber: $request->input('vat_id_number'),
            customerTypeId: $request->input('customer_type_id') ? (int) $request->input('customer_type_id') : null,
            industryId: $request->input('industry_id') ? (int) $request->input('industry_id') : null,
            countryId: $request->input('country_id') ? (int) $request->input('country_id') : null,
            message: $request->input('message'),
            leadId: $request->input('lead_id') ? (int) $request->input('lead_id') : null,
            street: $request->input('street'),
            city: $request->input('city'),
            postalCode: $request->input('postal_code'),
            state: $request->input('state'),
            addressCountryId: $request->input('address_country_id') ? (int) $request->input('address_country_id') : null,
            paymentTermTypeId: $request->input('payment_term_type_id') ? (int) $request->input('payment_term_type_id') : null,
            deliveryTermTypeId: $request->input('delivery_term_type_id') ? (int) $request->input('delivery_term_type_id') : null,
            shippingMethodTypeId: $request->input('shipping_method_type_id') ? (int) $request->input('shipping_method_type_id') : null,
            preferredContactMethod: $request->input('preferred_contact_method'),
            discounts: $request->input('discounts'),
        );

        $customerObj = $this->customerService->createCustomer($command);

        return back()->with([
            'success' => 'Customer created successfully.',
            'customer' => (new CustomerResource($customerObj))->resolve(),
        ]);
    }

    public function show(int $customer): Response
    {
        $customerEntity = $this->queryBus->ask(new GetCustomerDetailsQuery($customer));

        if (! $customerEntity) {
            abort(404);
        }

        $user = Auth::user();
        $workspaceId = $user ? ($user->current_workspace_id ?? 1) : 1;
        $initialData = $this->queryBus->ask(new GetCustomerInitialDataQuery($workspaceId));

        return Inertia::render('Customers/Show', [
            'customer' => (new CustomerResource($customerEntity))->resolve(),
            'availablePaymentTerms' => $initialData['availablePaymentTerms'],
            'availableDeliveryTerms' => $initialData['availableDeliveryTerms'],
            'availableShippingMethods' => $initialData['availableShippingMethods'],
            'availableIndustries' => $initialData['availableIndustries'],
            'users' => $initialData['users'],
        ]);
    }

    public function edit(int $customer): Response
    {
        $customerEntity = $this->queryBus->ask(new GetCustomerDetailsQuery($customer));

        if (! $customerEntity) {
            abort(404);
        }

        $user = Auth::user();
        $workspaceId = $user ? ($user->current_workspace_id ?? 1) : 1;
        $initialData = $this->queryBus->ask(new GetCustomerInitialDataQuery($workspaceId));
        $workspace = \Src\Domain\Workspace\Entities\Workspace::find($workspaceId);

        return Inertia::render('Customers/Edit', [
            'customer' => (new CustomerResource($customerEntity))->resolve(),
            ...$initialData,
            'workspaceCountryId' => $workspace?->country_id,
        ]);
    }

    public function update(UpdateCustomerRequest $request, int $customer): RedirectResponse
    {
        \Illuminate\Support\Facades\Log::info('Customer Update Request', $request->all());
        $command = new UpdateCustomerCommand(
            customerId: $customer,
            email: $request->input('email'),
            name: $request->input('name'),
            company: $request->input('company'),
            salutation: $request->input('salutation'),
            phone: $request->input('phone'),
            mobile: $request->input('mobile'),
            fax: $request->input('fax'),
            website: $request->input('website'),
            taxNumber: $request->input('tax_number'),
            vatNumber: $request->input('vat_number'),
            vatIdNumber: $request->input('vat_id_number'),
            customerTypeId: $request->input('customer_type_id') ? (int) $request->input('customer_type_id') : null,
            industryId: $request->input('industry_id') ? (int) $request->input('industry_id') : null,
            countryId: $request->input('country_id') ? (int) $request->input('country_id') : null,
            message: $request->input('message'),
            street: $request->input('street'),
            city: $request->input('city'),
            postalCode: $request->input('postal_code'),
            state: $request->input('state'),
            addressCountryId: $request->input('address_country_id') ? (int) $request->input('address_country_id') : null,
            paymentTermTypeId: $request->input('payment_term_type_id') ? (int) $request->input('payment_term_type_id') : null,
            deliveryTermTypeId: $request->input('delivery_term_type_id') ? (int) $request->input('delivery_term_type_id') : null,
            shippingMethodTypeId: $request->input('shipping_method_type_id') ? (int) $request->input('shipping_method_type_id') : null,
            preferredContactMethod: $request->input('preferred_contact_method'),
            discounts: $request->input('discounts'),
        );

        $customerObj = $this->customerService->updateCustomer($command);

        return to_route('customers.show', $customerObj)->with([
            'success' => 'Customer updated successfully.',
        ]);
    }

    public function destroy(int $customer): RedirectResponse
    {
        $this->customerService->deleteCustomer($customer);

        return back()->with('success', 'Customer deleted successfully.');
    }

    public function restore(int $customerId): RedirectResponse
    {
        $this->customerService->restoreCustomer($customerId);

        return back()->with('success', 'Customer restored successfully.');
    }

    public function toggleStatus(int $customer): RedirectResponse
    {
        $customerEntity = \Src\Domain\Customers\Entities\Customer::findOrFail($customer);

        if ($customerEntity->status === CustomerStatus::Active) {
            $customerEntity->archive();
        } else {
            $customerEntity->activate();
        }

        return back()->with('success', $customerEntity->isActive()
            ? 'Customer activated successfully.'
            : 'Customer archived successfully.'
        );
    }
}
