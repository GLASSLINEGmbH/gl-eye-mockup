<?php

namespace Src\Presentation\TermsPackagesManagement\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TermsPackageResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'workspace_id' => $this->workspace_id,
            'name' => $this->name,
            'description' => $this->description,
            'payment_term_type_id' => $this->payment_term_type_id,
            'delivery_term_type_id' => $this->delivery_term_type_id,
            'shipping_method_type_id' => $this->shipping_method_type_id,
            'is_default' => $this->is_default,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // Include related models when loaded (old single relationships - keep for backward compat)
            'payment_term_type' => $this->whenLoaded('paymentTermType'),
            'delivery_term_type' => $this->whenLoaded('deliveryTermType'),
            'shipping_method_type' => $this->whenLoaded('shippingMethodType'),

            // Include package options (new many-to-many relationships)
            'payment_options' => $this->whenLoaded('paymentOptions', function () {
                return $this->paymentOptions->map(fn ($option) => [
                    'id' => $option->id,
                    'name' => $option->name,
                    'code' => $option->code ?? null,
                    'is_default' => $option->pivot->is_default ?? false,
                ]);
            }),

            'delivery_options' => $this->whenLoaded('deliveryOptions', function () {
                return $this->deliveryOptions->map(fn ($option) => [
                    'id' => $option->id,
                    'name' => $option->name,
                    'code' => $option->code ?? null,
                    'is_default' => $option->pivot->is_default ?? false,
                ]);
            }),

            'shipping_method_options' => $this->whenLoaded('shippingMethodOptions', function () {
                return $this->shippingMethodOptions->map(fn ($option) => [
                    'id' => $option->id,
                    'name' => $option->name,
                    'code' => $option->code ?? null,
                    'is_default' => $option->pivot->is_default ?? false,
                ]);
            }),
        ];
    }
}
