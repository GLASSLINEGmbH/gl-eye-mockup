/**
 * Calculation utilities for offers
 */

export function calculateEffectiveDiscount(
    itemDiscount: number,
    customerDiscount: number,
    globalDiscount: number = 0
): number {
    // Logic: Either Customer Discount OR Global Discount. Never both.
    // If customer discount exists, it takes precedence.
    const effectiveGlobalDiscount = customerDiscount > 0 ? customerDiscount : globalDiscount;

    if (itemDiscount > 0 || effectiveGlobalDiscount > 0) {
        // Compound: 1 - ((1 - item) * (1 - global))
        const d1 = itemDiscount / 100;
        const d2 = effectiveGlobalDiscount / 100;

        const effective = 1 - (1 - d1) * (1 - d2);
        return effective * 100;
    }
    return 0;
}

export function calculateItemLineTotal(item: any, customerDiscountPercent: number = 0, globalDiscountPercent: number = 0): number {
    const quantity = Number(item.quantity) || 0;
    const variant = item.variant || {};
    const unitPrice = Number(item.unit_price) || Number(variant.price?.unit_price) || Number(variant.price?.amount) || Number(variant.price) || 0;

    if (quantity === 0 || unitPrice === 0) return 0;

    const uom = typeof variant.uom === 'string'
        ? variant.uom
        : (variant.uom?.code || item.uom);

    let baseTotal = 0;

    // If UOM is meter, we multiply by the total meters calculated
    if (uom === 'm' || uom === 'M' || uom === 'lfdm') {
        const totalMeters = calculateTotalMeters(item);
        baseTotal = (totalMeters ?? quantity) * unitPrice;
    } else {
        baseTotal = quantity * unitPrice;
    }

    const itemDiscount = Number(item.discount) || 0;
    let effectiveTotal = baseTotal;

    // Apply item discount
    if (itemDiscount > 0) {
        effectiveTotal = effectiveTotal * (1 - itemDiscount / 100);
    }

    const effectiveGlobalDiscount = customerDiscountPercent > 0 ? customerDiscountPercent : globalDiscountPercent;

    // Apply global/customer discount
    if (effectiveGlobalDiscount > 0) {
        effectiveTotal = effectiveTotal * (1 - effectiveGlobalDiscount / 100);
    }

    return Math.round(effectiveTotal * 100) / 100;
}

/**
 * Parses a numeric value from a string, handling European formatting (e.g., "3.000 mm" -> 3000)
 */
function parseNumericValue(val: any): number | null {
    if (typeof val === 'number') return val;
    if (!val) return null;

    let s = String(val).toLowerCase();

    // Remove common units
    s = s.replace(/mm/g, '').replace(/m/g, '').replace(/stk/g, '').trim();

    // Handle European thousands separator (e.g. "3.000" or "12.000")
    // If there is a dot followed by exactly 3 digits, and nothing else significant
    if (/\d+\.\d{3}$/.test(s)) {
        s = s.replace(/\./g, '');
    }

    const num = parseFloat(s);
    return isNaN(num) ? null : num;
}

export function calculateTotalMeters(item: any): number | null {
    if (!item.variant) return null;

    const uom = typeof item.variant.uom === 'string'
        ? item.variant.uom
        : (item.variant.uom?.code || item.uom);

    // Find length per piece in mm
    let lengthInMm: number | null = null;

    // 1. Check direct property
    if (item.delivery_length) {
        lengthInMm = parseNumericValue(item.delivery_length);
    } else if (item.variant.length) {
        lengthInMm = parseNumericValue(item.variant.length);
    }

    // 2. Check attribute options if not found or if we want to be attribute-driven
    // Check both attribute_options (legacy/direct) and selected_options (Resource)
    const options = item.variant.selected_options || item.variant.attribute_options;

    if (options) {
        const lengthAttr = options.find((opt: any) => {
            const code = opt.attribute?.code || opt.attribute_code || opt.code;
            const name = opt.attribute?.name || opt.attribute_name || opt.name;
            const nameStr = (typeof name === 'object' ? (name.de || name.en || Object.values(name)[0]) : name) || '';

            return code === 'delivery_length' ||
                code === 'length' ||
                nameStr === 'Länge' ||
                nameStr === 'Lieferlänge' ||
                nameStr === 'Delivery Length' ||
                nameStr === 'Length';
        });

        if (lengthAttr) {
            lengthInMm = parseNumericValue(lengthAttr.value_numeric || lengthAttr.value || lengthAttr.value_default);
        }
    }

    // If we have a length, then Total Meters = Quantity * (Length / 1000)
    if (lengthInMm && lengthInMm > 0) {
        return (Number(item.quantity) * lengthInMm) / 1000;
    }

    // Fallback: If UOM is 'm' but no fixed length is found, then Quantity is already meters
    if (uom === 'm' || uom === 'M' || uom === 'lfdm') {
        return Number(item.quantity);
    }

    return null;
}

export function calculateCustomerDiscountAmount(subtotal: number, discountPercent: number): number {
    if (subtotal <= 0 || discountPercent <= 0) return 0;
    return Math.round(subtotal * (discountPercent / 100) * 100) / 100;
}

