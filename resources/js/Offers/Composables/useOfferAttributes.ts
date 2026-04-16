import { useLocale } from '@/shared/composables/useLocale';
import { useLocalizedAttribute } from './useLocalizedAttribute';
import type { OfferItemForm } from '../Types';

// Extend the type locally to support properties we expect but might be missing in strict type
interface OfferItemWithAttrs extends OfferItemForm {
    selected_options?: Array<{
        attribute_code: string;
        attribute_name?: string;
        label?: string;
        value: string;
    }>;
    delivery_length?: number | string;
    // We might need to fetch these from variant if not on item
    variant?: any;
}

/**
 * Composable for handling offer item attributes.
 * Provides utilities for displaying and formatting item attributes.
 */
export function useOfferAttributes() {
    const { t, currentLocale } = useLocale();

    const { localizeLabel } = useLocalizedAttribute();

    /**
     * Get the localized name for the delivery_length attribute.
     * Falls back to a default label if not found.
     */
    function getDeliveryLengthAttributeName(item: OfferItemWithAttrs): string {
        // ... (existing option selection logic) ...
        const has = (arr: any) => Array.isArray(arr) && arr.length > 0;

        let options = [];
        if (has(item.selected_options)) {
            options = item.selected_options!;
        } else if (has((item as any).variant_attributes)) {
            options = (item as any).variant_attributes;
        } else if (has(item.variant?.category_attributes)) {
            options = item.variant?.category_attributes;
        } else if (has(item.variant?.selected_options)) {
            options = item.variant?.selected_options;
        } else if (has(item.variant?.attribute_options)) {
            options = item.variant?.attribute_options;
        }

        const deliveryLengthOption = options.find((opt: any) =>
            (opt.attribute_code === 'delivery_length' || opt.attribute_code === 'length') ||
            (opt.attribute?.code === 'delivery_length' || opt.attribute?.code === 'length') ||
            (opt.code === 'delivery_length' || opt.code === 'length')
        );

        if (deliveryLengthOption) {
            let label = deliveryLengthOption.attribute_name || deliveryLengthOption.attribute?.name || deliveryLengthOption.name || '';
            const localized = localizeLabel(label);
            if (localized) return localized;
        }

        return t('offers.deliveryLength') || 'Delivery Length';
    }

    /**
     * Get all attributes for an item, including delivery_length for the table description.
     * Returns an array of {label, value} objects.
     */
    function getAllAttributes(
        item: OfferItemWithAttrs,
    ): Array<{ label: string; value: string; code: string }> {
        // ... (existing option selection logic) ...
        const has = (arr: any) => Array.isArray(arr) && arr.length > 0;

        let options = [];
        if (has(item.selected_options)) {
            options = item.selected_options!;
        } else if (has((item as any).variant_attributes)) {
            options = (item as any).variant_attributes;
        } else if (has(item.variant?.category_attributes)) {
            options = item.variant?.category_attributes;
        } else if (has(item.variant?.selected_options)) {
            options = item.variant?.selected_options;
        } else if (has(item.variant?.attribute_options)) {
            options = item.variant?.attribute_options;
        }

        if (options.length === 0) return [];

        return options.map((opt: any) => {
            const code = opt.attribute_code || opt.attribute?.code || opt.code || '';
            let labelRaw = opt.attribute_name || opt.attribute?.name || opt.name || code || '';
            const label = localizeLabel(labelRaw);

            let value = opt.label || opt.value_numeric || opt.value || opt.value_default || '';

            if (opt.unit && value) {
                value = `${value} ${opt.unit}`;
            }

            return { label: String(label), value: String(value), code };
        }).filter((attr: { label: string; value: string; code: string }) =>
            attr.label && attr.value && attr.code !== 'delivery_length' && attr.code !== 'length'
        );
    }
    /**
     * Get the delivery_length value from item property OR attributes.
     * This ensures existing items show the value if it exists in the variant data.
     */
    function getDeliveryLengthValue(item: OfferItemWithAttrs): string | number | null {
        // Direct property check
        if (item.delivery_length !== undefined && item.delivery_length !== null) {
            return item.delivery_length;
        }

        // Helper to check if array has content
        const has = (arr: any) => Array.isArray(arr) && arr.length > 0;

        let options = [];
        if (has(item.selected_options)) {
            options = item.selected_options!;
        } else if (has((item as any).variant_attributes)) {
            options = (item as any).variant_attributes;
        } else if (has(item.variant?.category_attributes)) {
            options = item.variant?.category_attributes;
        } else if (has(item.variant?.selected_options)) {
            options = item.variant?.selected_options;
        } else if (has(item.variant?.attribute_options)) {
            options = item.variant?.attribute_options;
        }

        const deliveryLengthAttr = options.find((opt: any) =>
            (opt.attribute_code === 'delivery_length' || opt.attribute_code === 'length') ||
            (opt.attribute?.code === 'delivery_length' || opt.attribute?.code === 'length') ||
            (opt.code === 'delivery_length' || opt.code === 'length')
        );

        if (deliveryLengthAttr) {
            return deliveryLengthAttr.value_numeric || deliveryLengthAttr.value || deliveryLengthAttr.value_default || null;
        }

        return null;
    }

    return {
        getDeliveryLengthAttributeName,
        getAllAttributes,
        getDeliveryLengthValue,
    };
}

