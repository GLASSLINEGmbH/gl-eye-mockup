<?php

namespace Src\Application\Offer\Commands;

use Illuminate\Support\Facades\App;
use Src\Domain\Offer\Entities\Offer;
use Src\Infrastructure\Shared\Services\PdfService;

class GenerateOfferPdfCommand
{
    public function __construct(
        private PdfService $pdfService
    ) {}

    public function execute(Offer $offer)
    {
        $offer->load([
            'workspace.country',
            'customer.addresses',
            'items.product',
            'items.productVariant.attributeOptions.attribute',
            'items.customProduct.attributeOptions.attribute',
            'currency',
            'user',
            'system',
            'paymentTermType',
            'deliveryTermType',
            'shippingMethodType',
        ]);

        // Load Sales Contacts manually
        $salesContacts = collect();
        if (! empty($offer->contact_partner_ids)) {
            // Check if ContactPartner entity exists, otherwise use DB query
            if (class_exists(\Src\Domain\ContactPartners\Entities\ContactPartner::class)) {
                $salesContacts = \Src\Domain\ContactPartners\Entities\ContactPartner::whereIn('id', $offer->contact_partner_ids)->get();
            } else {
                // Fallback if class not found (shouldn't happen but safe)
                $salesContacts = \Illuminate\Support\Facades\DB::table('contact_partners')
                    ->whereIn('id', $offer->contact_partner_ids)
                    ->get();
            }
        }

        // Determine Locale from workspace's country
        $locale = $offer->workspace->country?->getLocale() ?? 'en';
        App::setLocale($locale);

        // Recalculate totals before generating PDF to ensure accuracy
        // This is critical for correct discount, VAT, and total calculations
        $offer->calculateTotals();
        $offer->save();

        // Prepare Data
        $data = $this->prepareData($offer, $salesContacts, $locale);

        // Load Fonts (Regular and Bold)
        $fontFiles = [
            'normal' => resource_path('fonts/UniversLTStd.otf'),
            'bold' => resource_path('fonts/UniversLTStd-Bold.otf'),
        ];

        $universFontCss = '';
        foreach ($fontFiles as $style => $path) {
            if (file_exists($path)) {
                $fontData = base64_encode(file_get_contents($path));
                $weight = ($style === 'bold') ? 'bold' : 'normal';
                $universFontCss .= "
                    @font-face {
                        font-family: 'Univers LT Std';
                        src: url('data:font/opentype;base64,{$fontData}') format('opentype');
                        font-weight: {$weight};
                        font-style: normal;
                    }
                ";
            }
        }

        // Prepare View Data
        $viewData = [
            'offer' => $data,
            'locale' => $locale,
            'universFontCss' => $universFontCss,
        ];

        // Generate PDF
        return $this->pdfService->create('offers.pdf.offer-simple', $viewData)
            ->headerView('offers.pdf.header', $viewData)
            ->footerView('offers.pdf.footer', $viewData)
            // ->headerHtml('<div style="font-size: 10px; text-align: center; width: 100%;">DEBUG HEADER</div>')
            // ->footerHtml('<div style="font-size: 10px; text-align: center; width: 100%;">DEBUG FOOTER</div>')
            ->name('offer-'.$offer->offer_no.'.pdf');
    }

    private function prepareData(Offer $offer, $salesContacts, string $locale): array
    {
        // Get Currency Info
        $currencySymbol = ($offer->currency?->symbol) ?: '€';
        $systemOfferText = $offer->system?->getLocalizedOfferText($locale);
        $combinedNotes = collect([$offer->notes, $systemOfferText])
            ->filter(fn (?string $text) => filled($text))
            ->implode("\n\n");

        // Get Billing Address
        $billingAddress = $offer->customer->addresses->first(fn ($addr) => $addr->address_type === \Src\Domain\Customers\Enums\AddressType::Billing)
            ?? $offer->customer->addresses->first();

        // Format Items (Using manual index for POS)
        // Get global customer discount for display in items table
        $globalDiscountPercent = (float) $offer->global_discount;

        $items = $offer->items->map(function ($item, $index) use ($globalDiscountPercent, $locale, $currencySymbol) {
            // Format variant attributes for display
            $attributes = [];
            if ($item->productVariant && $item->productVariant->attributeOptions) {
                foreach ($item->productVariant->attributeOptions as $option) {
                    $attrName = $option->attribute ? $option->attribute->getLocalizedName($locale) : '';
                    $value = $option->getLocalizedLabel($locale);
                    if ($attrName && $value) {
                        $attributes[] = [
                            'name' => $attrName,
                            'value' => $value,
                        ];
                    }
                }
            } elseif ($item->customProduct && $item->customProduct->attributeOptions) {
                // Handle custom product attributes
                foreach ($item->customProduct->attributeOptions as $option) {
                    $attrName = $option->attribute ? $option->attribute->getLocalizedName($locale) : '';
                    $value = $option->getLocalizedLabel($locale);
                    if ($attrName && $value) {
                        $attributes[] = [
                            'name' => $attrName,
                            'value' => $value,
                        ];
                    }
                }
            }

            // Calculate total meters for display
            $deliveryLengthMm = 0;
            if ($item->delivery_length) {
                // Parse from saved delivery_length
                $cleaned = preg_replace('/\s*(mm|m)\s*$/i', '', trim($item->delivery_length));
                if (preg_match('/^(\d{1,3}(?:\.\d{3})+)$/', $cleaned)) {
                    $deliveryLengthMm = (float) str_replace('.', '', $cleaned);
                } else {
                    $deliveryLengthMm = (float) $cleaned;
                }
            } elseif ($item->productVariant && $item->productVariant->length) {
                $deliveryLengthMm = (float) $item->productVariant->length;
            }

            $totalMeters = $deliveryLengthMm > 0 ? ($deliveryLengthMm / 1000) * $item->quantity : 0;

            // Determine which discount to show: item discount OR global customer discount
            $displayDiscount = $item->discount > 0 ? $item->discount : $globalDiscountPercent;

            // Calculate the discount amount in euros for this item
            // Base amount is: unit_price × (quantity or meters depending on UOM)
            $baseAmount = 0;
            if (in_array(strtolower($item->uom ?? ''), ['lfdm', 'm', 'meter'])) {
                $baseAmount = $item->unit_price * $totalMeters;
            } else {
                $baseAmount = $item->unit_price * $item->quantity;
            }
            $discountAmount = $baseAmount * ($displayDiscount / 100);

            // Get translated name: prioritize variant/custom product translations, fallback to item name
            $itemName = $item->name;
            if ($item->productVariant) {
                $itemName = $item->productVariant->getLocalizedName($locale);
            } elseif ($item->customProduct) {
                $itemName = $item->customProduct->getLocalizedName($locale);
            }

            return [
                'pos' => $index + 1,
                'quantity' => $item->quantity,
                'uom' => $item->uom,
                'name' => explode(' - ', $itemName)[0] ?? $itemName,
                'description' => $item->description ?? '',
                'image_path' => $item->productVariant->image_path ?? $item->customProduct->image_path ?? null,
                'unit_price' => $item->unit_price,
                'discount' => $item->discount,
                'total_net' => $item->price_total_net,
                'attributes' => $attributes, // Dynamic attributes
                'delivery_length_mm' => $deliveryLengthMm,
                'delivery_length_formatted' => $deliveryLengthMm > 0 ? number_format($deliveryLengthMm, 0, ',', '.').' mm' : null,
                'qty_formatted' => number_format((float) $item->quantity, 2, ',', '.'),
                'meter_formatted' => $totalMeters > 0 ? number_format($totalMeters, 2, ',', '.').' lfm' : null,
                'unit_price_formatted' => number_format((float) $item->unit_price, 2, ',', '.'),
                'discount_pct_formatted' => $displayDiscount > 0 ? number_format($displayDiscount, 1, ',', '.') : null,
                'discount_pct' => $displayDiscount,
                'discount_amount' => $discountAmount,
                'discount_amount_formatted' => $discountAmount > 0 ? number_format($discountAmount, 2, ',', '.') : null,
                'discount_display' => $displayDiscount > 0
                    ? number_format($displayDiscount, 1, ',', '.').'% (-'.number_format($discountAmount, 2, ',', '.').$currencySymbol.')'
                    : null,
                'line_total_net_formatted' => number_format((float) $item->price_total_net, 2, ',', '.'),
                'price_formatted' => number_format((float) $item->unit_price, 2, ',', '.').$currencySymbol,
                'total_formatted' => number_format((float) $item->price_total_net, 2, ',', '.').$currencySymbol,
                'image_url' => $this->getImageUrl($item),
                'sku' => $item->productVariant->sku ?? $item->customProduct->sku ?? $item->sku ?? '',
            ];
        });

        // Map Sales Contacts
        $mappedContacts = $salesContacts->map(function ($contact) {
            return [
                'name' => $contact->name,
                'role' => $contact->title ?? '',
                'phone' => $contact->phone,
                'email' => $contact->email,
                'image_path' => $contact->image_path,
            ];
        })->toArray();

        return [
            'number' => $offer->offer_no,
            'date' => $offer->created_at->format('d.m.Y'),
            'date_formatted' => $offer->created_at->format('d.m.Y'),
            'valid_until' => $offer->valid_until?->format('d.m.Y'),
            'customer_ref' => '',
            'bill_to' => [
                'company' => $offer->customer->company,
                'name' => $offer->customer->fullName(),
                'person_name' => $offer->customer->name, // Added person_name for template
                'line1' => $billingAddress->street ?? '', // Blade uses line1
                'zip' => $billingAddress->postal_code ?? '',
                'city' => $billingAddress->city ?? '',
                'country' => $billingAddress->country->name ?? '',
            ],
            'items' => $items,
            'subtotal' => $offer->subtotal,
            'base_subtotal_formatted' => number_format((float) $offer->subtotal, 2, ',', '.').$currencySymbol,
            'vat_rate' => $offer->vat_rate,
            'vat_rate_pct_formatted' => number_format((float) $offer->vat_rate, 2, ',', '.'),
            'vat_total' => $offer->vat,
            'vat_total_formatted' => number_format((float) $offer->vat, 2, ',', '.').$currencySymbol,
            'total_gross' => $offer->total,
            'total_gross_formatted' => number_format((float) $offer->total, 2, ',', '.').$currencySymbol,
            'notes' => $combinedNotes !== '' ? $combinedNotes : null,
            'sales_contacts' => $mappedContacts,

            // Delivery & Packaging Costs (from Phase 1 implementation)
            'transport_cost' => $offer->delivery_cost ?? 0,
            'transport_cost_formatted' => number_format((float) ($offer->delivery_cost ?? 0), 2, ',', '.').$currencySymbol,
            'delivery_cost' => $offer->delivery_cost ?? 0,
            'delivery_cost_formatted' => number_format((float) ($offer->delivery_cost ?? 0), 2, ',', '.').$currencySymbol,
            'packaging_cost' => $offer->packaging_cost ?? 0,
            'packaging_cost_formatted' => number_format((float) ($offer->packaging_cost ?? 0), 2, ',', '.').$currencySymbol,

            // Discount Amount (calculated from subtotal and global_discount)
            'global_discount_pct' => $offer->global_discount ?? 0,
            'discount_amount' => $offer->subtotal * (($offer->global_discount ?? 0) / 100),
            'discount_amount_formatted' => number_format((float) ($offer->subtotal * (($offer->global_discount ?? 0) / 100)), 2, ',', '.').$currencySymbol,
            'discount_display' => ($offer->global_discount ?? 0) > 0
                ? number_format((float) ($offer->global_discount ?? 0), 1, ',', '.').'% (-'.number_format((float) ($offer->subtotal * (($offer->global_discount ?? 0) / 100)), 2, ',', '.').$currencySymbol.')'
                : null,

            // Terms (from Package)
            'payment_term_name' => $offer->paymentTermType?->name ?? '',
            'delivery_term_name' => $offer->deliveryTermType?->name ?? '',
            'shipping_method_name' => $offer->shippingMethodType?->name ?? '',

        ];
    }

    /**
     * Get base64 encoded image URL for PDF display.
     */
    private function getImageUrl($item): ?string
    {
        $imagePath = $item->productVariant->image_path ?? $item->customProduct->image_path ?? null;

        if (empty($imagePath)) {
            return null;
        }

        // Handle /storage/ prefixed paths
        if (str_starts_with($imagePath, '/storage/')) {
            $imagePath = str_replace('/storage/', 'storage/', $imagePath);
        }

        $fullPath = public_path($imagePath);

        if (! file_exists($fullPath)) {
            return null;
        }

        $mimeType = mime_content_type($fullPath) ?: 'image/png';

        return 'data:'.$mimeType.';base64,'.base64_encode(file_get_contents($fullPath));
    }
}
