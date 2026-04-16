import { computed, type Ref, type ComputedRef, unref } from 'vue';
import { calculateItemLineTotal } from '../Utils/offerCalculations';
import type { OfferItemForm } from '../Types';

export interface OfferTotals {
    itemsSubtotal: number;
    subtotal: number;
    totalDiscountAmount: number;
    vatRate: number;
    vatAmount: number;
    total: number;
    transport: number;
    packaging: number;
    effectiveDiscountPercent: number;
}

interface UseOfferTotalsParams {
    items: Ref<OfferItemForm[]> | ComputedRef<OfferItemForm[]>;
    customerDiscountPercent: Ref<number> | ComputedRef<number>;
    globalDiscountPercent: Ref<number> | ComputedRef<number>;
    vatRate?: Ref<number> | ComputedRef<number>;
    packagingCost?: Ref<number> | ComputedRef<number>;
    deliveryCost?: Ref<number> | ComputedRef<number>;
}

/**
 * Composable for calculating offer totals with consistent discount logic.
 * 
 * Business Rule: Either Customer Discount OR Global Discount, never both.
 * If customer discount exists (>0), it takes precedence over global discount.
 * 
 * @param params - Reactive parameters for calculation
 * @returns Computed offer totals object
 */
export function useOfferTotals(params: UseOfferTotalsParams) {
    const offerTotals = computed<OfferTotals>(() => {
        const items = unref(params.items);
        const customerDisc = unref(params.customerDiscountPercent) ?? 0;
        const globalDisc = unref(params.globalDiscountPercent) ?? 0;
        const vat = unref(params.vatRate) ?? 19;

        // Calculate items subtotal (before any global discounts)
        let itemsSubtotal = 0;
        items.forEach(item => {
            itemsSubtotal += calculateItemLineTotal(item as any, 0, 0);
        });

        // Apply exclusive discount logic: Customer OR Global, never both
        const effectiveGlobalDiscount = customerDisc > 0 ? customerDisc : globalDisc;

        let subtotal = itemsSubtotal;
        let totalDiscountAmount = 0;

        if (effectiveGlobalDiscount > 0) {
            const factor = 1 - (effectiveGlobalDiscount / 100);
            const finalPrice = itemsSubtotal * factor;
            totalDiscountAmount = Math.round((itemsSubtotal - finalPrice) * 100) / 100;
            subtotal = itemsSubtotal - totalDiscountAmount;
        }

        // Add packaging and delivery costs (after discount, before VAT)
        const packaging = unref(params.packagingCost) ?? 0;
        const transport = unref(params.deliveryCost) ?? 0;
        const subtotalWithCosts = subtotal + packaging + transport;

        // Calculate VAT on post-discount subtotal + costs
        const vatAmount = Math.round(subtotalWithCosts * (vat / 100) * 100) / 100;
        const total = subtotalWithCosts + vatAmount;

        return {
            itemsSubtotal,
            subtotal,
            totalDiscountAmount,
            vatRate: vat,
            vatAmount,
            total,
            transport,
            packaging,
            effectiveDiscountPercent: effectiveGlobalDiscount,
        };
    });

    return {
        offerTotals,
    };
}
