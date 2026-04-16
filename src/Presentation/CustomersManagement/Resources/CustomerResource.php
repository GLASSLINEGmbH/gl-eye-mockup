<?php

declare(strict_types=1);

namespace Src\Presentation\CustomersManagement\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var \Src\Domain\Customers\Entities\CustomerAddress|null $primaryAddress */
        $primaryAddress = $this->addresses->where('is_default', true)->first() ?: $this->addresses->first();
        $preference = $this->preference;

        return [
            'id' => $this->id,
            'workspace_id' => $this->workspace_id,
            'email' => $this->email,
            'name' => $this->name,
            'company' => $this->company,
            'salutation' => $this->salutation?->value,
            'phone' => $this->phone,
            'mobile' => $this->mobile,
            'fax' => $this->fax,
            'website' => $this->website,
            'tax_number' => $this->tax_number,
            'vat_number' => $this->vat_number,
            'vat_id_number' => $this->vat_id_number,
            'customer_type_id' => $this->customer_type_id,
            'industry_id' => $this->industry_id,
            'country_id' => $this->country_id,
            'message' => $this->message,
            'status' => $this->status?->value,
            'display_name' => $this->display_name,
            'full_name' => $this->full_name,
            'is_active' => $this->isActive(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Revenue Data
            'revenue' => $this->yearlyRevenues->where('year', now()->year)->sum('revenue'),
            'offer_volume' => $this->yearlyRevenues->where('year', now()->year)->sum('offer_volume'),
            'total_revenue' => $this->yearlyRevenues->sum('revenue'),
            'total_offer_volume' => $this->yearlyRevenues->sum('offer_volume'),
            'map_colors' => $this->mapData->cached_colors ?? [],

            // Flattened Address fields for form binding
            'street' => $primaryAddress?->street,
            'city' => $primaryAddress?->city,
            'postal_code' => $primaryAddress?->postal_code,
            'state' => $primaryAddress?->state,
            'address_country_id' => $primaryAddress?->country_id,
            'address_country' => $primaryAddress?->country?->name,
            'formatted_address' => $primaryAddress?->formatted_address,
            'region' => $primaryAddress?->region?->name,

            // Flattened Preference fields for form binding
            'payment_term_type_id' => $this->payment_term_type_id ?: $preference?->payment_term_type_id,
            'delivery_term_type_id' => $this->delivery_term_type_id ?: $preference?->delivery_term_type_id,
            'shipping_method_type_id' => $this->shipping_method_type_id ?: $preference?->shipping_method_type_id,
            'payment_term' => $this->paymentTermType?->name ?: $preference?->paymentTermType?->name,
            'delivery_term' => $this->deliveryTermType?->name ?: $preference?->deliveryTermType?->name,
            'shipping_method' => $this->shippingMethodType?->name ?: $preference?->shippingMethodType?->name,
            'preferred_contact_method' => $preference?->preferred_contact_method?->value,

            // Simplified Discounts (Array of numbers/percentages)
            'discounts' => $this->discounts ?? [],

            // Relationships (keep original structure as well just in case)
            'customer_type' => $this->whenLoaded('customerType'),
            'industry' => $this->whenLoaded('industry'),
            'country' => $this->whenLoaded('country'),
            'workspace' => $this->whenLoaded('workspace'),
            'addresses' => $this->whenLoaded('addresses'),
            'preference' => $this->whenLoaded('preference'),
            // 'terms_package' relationship removed
            'assignment' => $this->whenLoaded('assignment'),
            'metrics' => $this->whenLoaded('metrics'),
            'contact_persons' => $this->whenLoaded('contactPersons'),
            'bank_accounts' => $this->whenLoaded('bankAccounts'),
        ];
    }
}
