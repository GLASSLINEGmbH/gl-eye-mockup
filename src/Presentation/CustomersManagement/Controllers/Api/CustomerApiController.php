<?php

declare(strict_types=1);

namespace Src\Presentation\CustomersManagement\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Customers\Commands\CreateCustomer\CreateCustomerCommand;
use Src\Application\Customers\Commands\UpdateCustomer\UpdateCustomerCommand;
use Src\Application\Customers\Queries\GetCustomerDetails\GetCustomerDetailsQuery;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Application\Customers\Services\CustomerService;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Presentation\CustomersManagement\Requests\StoreCustomerRequest;
use Src\Presentation\CustomersManagement\Requests\UpdateCustomerRequest;
use Src\Presentation\CustomersManagement\Resources\CustomerResource;

class CustomerApiController
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly QueryBusContract $queryBus,
        private readonly WorkspaceService $workspaceService,
    ) {}

    public function store(StoreCustomerRequest $request): JsonResponse
    {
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
            customerTypeId: $request->input('customer_type_id'),
            industryId: $request->input('industry_id'),
            countryId: $request->input('country_id'),
            message: $request->input('message'),
            leadId: $request->input('lead_id'),
            street: $request->input('street'),
            city: $request->input('city'),
            postalCode: $request->input('postal_code'),
            state: $request->input('state'),
            addressCountryId: $request->input('address_country_id'),
            paymentTermTypeId: $request->input('payment_term_type_id'),
            deliveryTermTypeId: $request->input('delivery_term_type_id'),
            shippingMethodTypeId: $request->input('shipping_method_type_id'),
            preferredContactMethod: $request->input('preferred_contact_method'),
            discounts: $request->input('discounts'),
        );

        $customer = $this->customerService->createCustomer($command);
        $customer->load(['addresses', 'preference', 'customerType', 'industry', 'country']);

        return response()->json([
            'success' => 'Customer created successfully.',
            'customer' => (new CustomerResource($customer))->resolve(),
        ]);
    }

    public function update(UpdateCustomerRequest $request, int $customer): JsonResponse
    {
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
            customerTypeId: $request->input('customer_type_id'),
            industryId: $request->input('industry_id'),
            countryId: $request->input('country_id'),
            message: $request->input('message'),
            street: $request->input('street'),
            city: $request->input('city'),
            postalCode: $request->input('postal_code'),
            state: $request->input('state'),
            addressCountryId: $request->input('address_country_id'),
            paymentTermTypeId: $request->input('payment_term_type_id'),
            deliveryTermTypeId: $request->input('delivery_term_type_id'),
            shippingMethodTypeId: $request->input('shipping_method_type_id'),
            preferredContactMethod: $request->input('preferred_contact_method'),
            discounts: $request->input('discounts'),
        );

        $customer = $this->customerService->updateCustomer($command);
        $customer->load(['addresses', 'preference', 'customerType', 'industry', 'country']);

        return response()->json([
            'success' => 'Customer updated successfully.',
            'customer' => (new CustomerResource($customer))->resolve(),
        ]);
    }

    /**
     * Show a single customer
     */
    public function show(int $customer): JsonResponse
    {
        $customerEntity = $this->queryBus->ask(new GetCustomerDetailsQuery($customer));

        if (! $customerEntity) {
            return response()->json([
                'error' => 'Customer not found.',
            ], 404);
        }

        return response()->json((new CustomerResource($customerEntity))->resolve());
    }

    /**
     * Search customers with minimum character requirement
     */
    public function search(Request $request): JsonResponse
    {
        $query = (string) $request->input('query', '');

        // Require minimum 2 characters, otherwise return suggestions
        if (strlen(trim($query)) < 2) {
            $activeWorkspace = $this->workspaceService->getActiveWorkspace();

            $suggestionQuery = new ListCustomersQuery(
                workspaceId: $activeWorkspace->id,
                suggested: true
            );

            $result = $this->queryBus->ask($suggestionQuery);
            $suggestions = $result['customers'];

            return response()->json([
                'data' => CustomerResource::collection($suggestions)->resolve(),
                'message' => 'Suggested customers',
                'is_suggestion' => true,
            ]);
        }

        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        $customersQuery = new ListCustomersQuery(
            workspaceId: $activeWorkspace->id,
            search: $query
        );

        $result = $this->queryBus->ask($customersQuery);
        $customers = $result['customers'];

        return response()->json([
            'data' => CustomerResource::collection($customers)->resolve(),
        ]);
    }
}
