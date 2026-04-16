import { computed, type Ref } from 'vue';
import { useLocalizedAttribute } from './useLocalizedAttribute';

export interface AttributeFilter {
    key: string;
    name: string;
    values: string[];
}

/**
 * Composable for filtering products by attributes.
 * Extracts available attributes from the product list and provides filtering logic.
 */
export function useAttributeFilters(products: Ref<any[] | undefined>) {

    // Extract available attributes from the products list
    const categoryAttributes = computed<AttributeFilter[]>(() => {
        if (!products.value || !Array.isArray(products.value) || products.value.length === 0) return [];

        const attributesMap = new Map<string, { name: string; values: Set<string> }>();

        products.value.forEach(product => {
            // Check 'category_attributes' array on product
            if (product.category_attributes && Array.isArray(product.category_attributes)) {
                product.category_attributes.forEach((attr: any) => {
                    if (attr.visible && attr.value_default) {
                        // Backend now sends localized string for name, but keep code as key if possible
                        const key = attr.code || attr.name;

                        // Handle name using unified composable
                        const { localizeLabel } = useLocalizedAttribute();
                        const name = localizeLabel(attr.name);

                        if (!attributesMap.has(key)) {
                            attributesMap.set(key, { name: name, values: new Set() });
                        }
                        attributesMap.get(key)?.values.add(String(attr.value_default));
                    }
                });
            }
            // Check 'attribute_options' or other structures if necessary
        });

        return Array.from(attributesMap.entries()).map(([key, data]) => ({
            key,
            name: data.name,
            values: Array.from(data.values).sort()
        }));
    });

    // Filter function
    function filterProductsByAttributes(currentProducts: any[], activeFilters: Record<string, string[]>) {
        if (!currentProducts) return [];

        return currentProducts.filter(product => {
            return Object.entries(activeFilters).every(([filterKey, filterValues]) => {
                if (!filterValues || filterValues.length === 0) return true;

                // Find the attribute in the product
                // We assume flat structure or check category_attributes
                const productAttr = product.category_attributes?.find((a: any) => (a.code || a.name) === filterKey);

                if (!productAttr) return false;

                // Check if value matches
                return filterValues.includes(String(productAttr.value_default));
            });
        });
    }

    return {
        categoryAttributes,
        filterProductsByAttributes
    };
}

