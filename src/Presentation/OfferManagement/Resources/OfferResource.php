<?php

declare(strict_types=1);

namespace Src\Presentation\OfferManagement\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Src\Presentation\CustomersManagement\Resources\CustomerResource;

class OfferResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'offer_no' => $this->offer_no,
            'workspace_id' => $this->workspace_id,
            'country_id' => $this->country_id,
            'currency_id' => $this->currency_id,
            'customer_id' => $this->customer_id,
            'user_id' => $this->user_id,
            'price_list_id' => $this->price_list_id,
            'title' => $this->title,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'sales_stage' => $this->sales_stage?->value,
            'sales_stage_label' => $this->sales_stage?->label(),
            'sales_stage_percentage' => $this->sales_stage?->percentage(),
            'sales_stage_sort_order' => $this->sales_stage?->sortOrder(),
            'sales_stage_color' => $this->sales_stage?->color(),
            'subtotal' => (float) $this->subtotal,
            'vat_rate' => (float) $this->vat_rate,
            'vat' => (float) $this->vat,
            'global_discount' => (float) $this->global_discount,
            'total' => (float) $this->total,
            'delivery_cost' => (float) ($this->delivery_cost ?? 0),
            'packaging_cost' => (float) ($this->packaging_cost ?? 0),
            'notes' => $this->notes,
            'valid_until' => $this->valid_until ? $this->valid_until->toDateString() : null,
            'current_step' => $this->current_step,
            'system_id' => $this->system_id,
            'contact_partner_ids' => $this->contact_partner_ids,
            'is_editable' => $this->canBeEdited() && \Illuminate\Support\Facades\Gate::allows('update', $this->resource),
            'pdf_preview_confirmed_at' => $this->pdf_preview_confirmed_at?->toISOString(),
            'confirmed_by' => $this->confirmed_by,
            'is_confirmed' => $this->pdf_preview_confirmed_at !== null,
            'confirmed_by_name' => $this->whenLoaded('confirmedByUser', fn () => $this->confirmedByUser?->name),
            'view_count' => (int) ($this->view_count ?? 0),
            'viewed_at'  => $this->viewed_at?->toISOString(),

            'payment_term_type_id' => $this->payment_term_type_id,
            'delivery_term_type_id' => $this->delivery_term_type_id,
            'shipping_method_type_id' => $this->shipping_method_type_id,
            'payment_term_name' => $this->paymentTermType?->name,
            'delivery_term_name' => $this->deliveryTermType?->name,
            'shipping_method_name' => $this->shippingMethodType?->name,
            'terms_package_id' => null,
            'terms_package_name' => null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Relationships
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'items' => OfferItemResource::collection($this->whenLoaded('items')),
            'workspace' => $this->when($this->relationLoaded('workspace'), function () {
                return [
                    'id' => $this->workspace->id,
                    'name' => $this->workspace->name,
                ];
            }),
            'currency' => $this->when($this->relationLoaded('currency'), function () {
                return [
                    'id' => $this->currency->id,
                    'code' => $this->currency->code,
                    'symbol' => $this->currency->symbol,
                ];
            }),
        ];
    }
}
