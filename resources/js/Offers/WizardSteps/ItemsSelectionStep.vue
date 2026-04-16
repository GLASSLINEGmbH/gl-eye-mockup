<script setup lang="ts">
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { useLocale } from '@/shared/composables/useLocale';
import { useOfferAttributes } from '../Composables/useOfferAttributes';
import { useSystemCategories } from '../Composables/useSystemCategories';
import { useOfferTotals } from '../Composables/useOfferTotals';
import { toast } from 'vue-sonner';
import { formatCurrency, formatNumber } from '@/shared/lib/formatters';
import { usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import OfferPricingSummary from './Components/OfferPricingSummary.vue';
import OfferItemsTable from './Components/OfferItemsTable.vue';
import ProductPickerSheet from './Components/ProductPickerSheet.vue';
import SystemCategoriesGrid from './Components/SystemCategoriesGrid.vue';
import SelectionSkeleton from './SelectionSkeleton.vue';
import type { OfferItemForm } from '../Types';

// Define Props
interface Props {
    systemId?: number | null;
    systemName?: string | null;
    items?: OfferItemForm[]; // from v-model
    modelValue: OfferItemForm[];
    customerDiscountPercent?: number;
    currencyCode?: string | null;
    currencySymbol?: string | null;
    countryId?: number | null;
    isLoading?: boolean;
    globalDiscount?: number;
    packagingCost?: number;
    deliveryCost?: number;
}

const props = withDefaults(defineProps<Props>(), {
    systemId: null,
    systemName: null,
    modelValue: () => [],
    customerDiscountPercent: 0,
    currencyCode: 'EUR',
    currencySymbol: '€',
    countryId: null,
    isLoading: false,
    globalDiscount: 0,
    packagingCost: 0,
    deliveryCost: 0
});

const emit = defineEmits<{
    (e: 'update:modelValue', value: OfferItemForm[]): void;
    (e: 'updateGlobalDiscount', percent: number): void;
    (e: 'update:packagingCost', value: number): void;
    (e: 'update:deliveryCost', value: number): void;
}>();

const { t, localize } = useLocale();

// Use composable for system categories management
// We map props.systemId and props.countryId to refs
const systemIdRef = computed(() => props.systemId ?? null);
const countryIdRef = computed(() => props.countryId ?? null);

const {
    categories: systemCategories,
    isLoading: isLoadingCategories,
    reload: reloadCategories,
} = useSystemCategories(systemIdRef, countryIdRef);

// Get workspace from Inertia shared props
const page = usePage();
const activeWorkspace = computed(() => (page.props.workspace as any)?.active ?? null);

// Component state
const isSheetOpen = ref(false);
const activeCategory = ref<any | null>(null);
const manualGlobalDiscountPercent = ref(props.globalDiscount ?? 0);

// Watch for prop changes to keep local ref in sync
watch(() => props.globalDiscount, (newVal) => {
    if (newVal !== undefined && newVal !== manualGlobalDiscountPercent.value) {
        manualGlobalDiscountPercent.value = newVal;
    }
});

// Watch for workspace changes and reload categories
watch(
    () => activeWorkspace.value?.id,
    async (newWorkspaceId, oldWorkspaceId) => {
        if (
            newWorkspaceId !== oldWorkspaceId &&
            newWorkspaceId !== undefined &&
            oldWorkspaceId !== undefined &&
            props.systemId !== null
        ) {
            reloadCategories();
        }
    },
);

// Watch for country changes
watch(
    () => props.countryId,
    async (newCountryId, oldCountryId) => {
        if (
            newCountryId !== oldCountryId &&
            newCountryId !== undefined &&
            oldCountryId !== undefined &&
            props.systemId !== null
        ) {
            reloadCategories();
        }
    },
);

// Format currency helper
const formatCurrencyHelper = (amount: number | string | null | undefined): string => {
    return formatCurrency(
        amount,
        props.currencySymbol ?? '€',
    );
};

const { getDeliveryLengthAttributeName, getAllAttributes, getDeliveryLengthValue } =
    useOfferAttributes();

const currentItems = computed(() => {
    let items = props.modelValue;

    // If items is an object with numeric keys (like {0: [...]}), convert to array
    if (items && typeof items === 'object' && !Array.isArray(items)) {
        items = Object.values(items);
    }

    // Ensure it's an array
    if (!Array.isArray(items)) {
        items = items ? [items] : [];
    }

    // Flatten if nested (e.g., [[item1, item2]] -> [item1, item2])
    const flattened = items.flat();

    // Filter out any null, undefined, or invalid items
    // Include both regular variants and custom products
    return flattened.filter(item => item && (item.product_variant_id || item.custom_product_id));
});

// Use unified offer totals calculation composable
const { offerTotals } = useOfferTotals({
    items: currentItems,
    customerDiscountPercent: computed(() => props.customerDiscountPercent ?? 0),
    globalDiscountPercent: manualGlobalDiscountPercent,
    vatRate: ref(19), // TODO: Get from workspace/country settings
    packagingCost: computed(() => props.packagingCost ?? 0),
    deliveryCost: computed(() => props.deliveryCost ?? 0),
});



// Sheet management
const openSheetForCategory = (category: any) => {
    activeCategory.value = category;
    isSheetOpen.value = true;
};

// Update model value helper
const updateModelValue = (newItems: OfferItemForm[]) => {
    emit('update:modelValue', newItems);
};

// Item handlers
const handleAddItem = (product: any, quantity: number) => {
    const isCustomProduct = product.is_custom === true;
    const newItems = [...props.modelValue];

    // Find existing item - check for custom product or regular variant
    const existingIndex = isCustomProduct
        ? props.modelValue.findIndex(i => i.custom_product_id === product.custom_product_id)
        : props.modelValue.findIndex(i => i.product_variant_id === product.id);

    if (existingIndex > -1) {
        // Update existing - create NEW object to trigger reactivity
        newItems[existingIndex] = {
            ...newItems[existingIndex],
            quantity: newItems[existingIndex].quantity + quantity
        };
        const productName = typeof product.name === 'object' ? localize(product.name) : product.name;
        toast.info(t('common.updated'), {
            description: `${productName} ${t('common.quantity')} +${quantity}`,
        });
    } else {
        // Add new item
        if (isCustomProduct) {
            // Handle custom product
            const newItem: OfferItemForm = {
                custom_product_id: product.custom_product_id,
                is_custom: true,
                quantity: quantity,
                variant: product,
                unit_price: product.unit_price,
            };
            newItems.push(newItem);
            const productName = typeof product.name === 'object' ? localize(product.name) : product.name;
            toast.success(t('common.added'), {
                description: `${quantity}x ${productName} ${t('offers.messages.addedToOffer')}`,
            });
        } else {
            // Handle regular catalog product
            // Extract delivery_length if it exists in attributes
            // Check selected_options, category_attributes, attribute_options
            // Check codes 'delivery_length', 'length' AND names 'Lieferlänge', 'Länge'
            const findLengthAttr = (arr: any[]) => {
                if (!arr) return undefined;
                return arr.find((opt: any) => {
                    const code = opt.attribute_code || opt.code || opt.attribute?.code;
                    const name = opt.attribute_name || opt.name || opt.attribute?.name;
                    const nameStr = (typeof name === 'object' ? (name.de || name.en || Object.values(name)[0]) : name) || '';

                    return code === 'delivery_length' ||
                        code === 'length' ||
                        nameStr === 'Lieferlänge' ||
                        nameStr === 'Länge' ||
                        nameStr === 'Delivery Length' ||
                        nameStr === 'Length';
                });
            };

            const deliveryLengthAttr =
                findLengthAttr(product.selected_options) ||
                findLengthAttr(product.category_attributes) ||
                findLengthAttr(product.attribute_options);

            const deliveryLength = deliveryLengthAttr ? (deliveryLengthAttr.value_numeric || deliveryLengthAttr.value || deliveryLengthAttr.value_default) : null;

            const newItem: OfferItemForm = {
                product_variant_id: product.id,
                quantity: quantity,
                variant: product,
                delivery_length: deliveryLength ?? undefined
            };
            newItems.push(newItem);
            toast.success(t('common.added'), {
                description: `${quantity}x ${localize(product.name)} ${t('offers.messages.addedToOffer')}`,
            });
        }
    }
    updateModelValue(newItems);
};

const handleUpdateItem = (itemId: number, updates: Partial<OfferItemForm>, isCustom: boolean = false) => {
    const index = currentItems.value.findIndex(i => {
        if (isCustom || i.is_custom) {
            return i.custom_product_id === itemId;
        }
        return (i as any).id === itemId || i.product_variant_id === itemId;
    });

    if (index > -1) {
        const newItems = [...currentItems.value];
        newItems[index] = { ...newItems[index], ...updates };
        updateModelValue(newItems);
    }
};

const handleRemoveItem = (itemId: number, isCustom: boolean = false) => {
    const newItems = currentItems.value.filter(i => {
        if (isCustom || i.is_custom) {
            return i.custom_product_id !== itemId;
        }
        return (i as any).id !== itemId && i.product_variant_id !== itemId;
    });
    updateModelValue(newItems);
};



const handleUpdateQuantityEvent = (item: OfferItemForm, quantity: number) => {
    const isCustom = item.is_custom === true;
    const itemId = isCustom ? item.custom_product_id! : ((item as any).id || item.product_variant_id!);
    handleUpdateItem(itemId, { quantity: Math.max(1, quantity) }, isCustom);
};

const handleRemoveItemEvent = (item: OfferItemForm) => {
    const isCustom = item.is_custom === true;
    const itemId = isCustom ? item.custom_product_id! : ((item as any).id || item.product_variant_id!);
    handleRemoveItem(itemId, isCustom);
};

// Handle when a custom product is created and needs to be added to the category list
const handleCustomProductCreated = (product: any) => {
    // Add the product directly to the active category's products array
    // so it shows immediately in the sheet without needing a full reload
    if (activeCategory.value && activeCategory.value.is_virtual) {
        // Create a new products array to trigger reactivity
        const currentProducts = Array.isArray(activeCategory.value.products)
            ? [...activeCategory.value.products]
            : [];

        // Format the product to match the expected structure for the sheet
        // Preserve category_attributes from the API response for proper display
        const formattedProduct = {
            id: `custom_${product.custom_product_id || product.id}`,
            custom_product_id: product.custom_product_id || product.id,
            is_custom: true,
            sku: product.sku,
            name: product.name,
            image_path: product.image_path,
            unit_price: product.unit_price,
            uom: product.uom,
            price: product.price || {
                unit_price: product.unit_price,
                amount: product.unit_price,
            },
            attribute_options: [],
            category_attributes: product.category_attributes || [],
        };

        currentProducts.push(formattedProduct);
        activeCategory.value = {
            ...activeCategory.value,
            products: currentProducts,
            variants_count: currentProducts.length,
        };
    }

    // Also reload categories in the background to sync with server
    reloadCategories();
};

</script>

<template>
    <div class="space-y-4">
        <!-- Loading state -->
        <SelectionSkeleton v-if="isLoadingCategories || props.isLoading" />

        <!-- Category cards -->
        <SystemCategoriesGrid v-else-if="systemCategories.length > 0" :categories="systemCategories"
            :system-name="props.systemName" :active-category-id="activeCategory?.id ?? null"
            @select-category="openSheetForCategory" />

        <div v-else class="py-8 text-center text-muted-foreground border rounded-lg border-dashed">
            {{ t('offers.messages.noCategoriesFound') }}
        </div>


        <!-- Items table -->
        <OfferItemsTable 
            :items="currentItems"
            :customer-discount-percent="props.customerDiscountPercent"
            :global-discount-percent="manualGlobalDiscountPercent"
            :currency-symbol="props.currencySymbol"
            @update-quantity="handleUpdateQuantityEvent"
            @remove-item="handleRemoveItemEvent" 
        />

        <!-- Pricing Summary -->
        <OfferPricingSummary :items-count="currentItems.length" :offer-totals="offerTotals"
            :customer-discount-percent="props.customerDiscountPercent" :currency-code="props.currencyCode"
            :currency-symbol="props.currencySymbol" :initial-global-discount="manualGlobalDiscountPercent"
            :packaging-cost="props.packagingCost ?? 0"
            :delivery-cost="props.deliveryCost ?? 0"
            @update-global-discount="
                (percent) => { manualGlobalDiscountPercent = percent; emit('updateGlobalDiscount', percent); }
            "
            @update-packaging-cost="(value) => emit('update:packagingCost', value)"
            @update-delivery-cost="(value) => emit('update:deliveryCost', value)" />

        <!-- Product Picker Sheet -->
        <ProductPickerSheet :open="isSheetOpen" :category="activeCategory" :currency-code="props.currencyCode"
            :currency-symbol="props.currencySymbol" :loading="isLoadingCategories" @update:open="isSheetOpen = $event"
            @add-item="handleAddItem" @custom-product-created="handleCustomProductCreated" />
    </div>
</template>

<style scoped>
.item-row {
    transition: background-color 0.3s ease;
}
</style>
