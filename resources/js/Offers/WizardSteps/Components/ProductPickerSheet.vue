<script setup lang="ts">
import { useAttributeFilters } from '../../Composables/useAttributeFilters';
import { useLocalizedAttribute } from '../../Composables/useLocalizedAttribute';
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Input } from '@/shared/components/ui/input';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHeader,
    SheetTitle,
} from '@/shared/components/ui/sheet';
import { useLocale } from '@/shared/composables/useLocale';
import { formatCurrency } from '@/shared/lib/formatters';
import { formatUom } from '../../Utils/offerFormatting';
import { Minus, Package, Plus as PlusIcon } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import ProductCardSkeleton from './ProductCardSkeleton.vue';
import CustomProductInlineForm from './CustomProductInlineForm.vue';

const page = usePage();
const canCreateCustomProducts = computed(() => (page.props.auth as any)?.can?.['custom-products.create'] || false);

// Define Product type (loose for compatibility)
interface ProductWithPricing {
    id: number;
    name: any;
    sku?: string;
    slug?: string;
    image_path?: string;
    main_image_path?: string;
    price?: number | { unit_price: number };
    uom?: any;
    attribute_options?: any[]; // Correct field from backend
    selected_options?: any[]; // Legacy fallback
    category_attributes?: any[];
    [key: string]: any;
}

interface Props {
    open: boolean;
    category: any | null;
    currencyCode?: string | null;
    currencySymbol?: string | null;
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    category: null,
    currencyCode: 'EUR',
    currencySymbol: '€',
    loading: false,
});

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'add-item', product: ProductWithPricing, quantity: number): void;
    (e: 'custom-product-created', product: any): void;
}>();

// Custom product inline form state
const showCustomProductForm = ref(false);

const { localize, t } = useLocale();
const { localizeLabel } = useLocalizedAttribute();

const searchQuery = ref('');
const activeFilters = ref<Record<string, string[]>>({});
const productQuantities = ref<Record<number, number>>({});

// Use attribute filters composable
const productsRef = computed(() => props.category?.products);
const { categoryAttributes, filterProductsByAttributes } =
    useAttributeFilters(productsRef);

// Filtered products
const filteredProducts = computed(() => {
    if (!props.category?.products) return [];

    let products = props.category.products;

    // Apply search query
    if (searchQuery.value.trim()) {
        const query = searchQuery.value.toLowerCase().trim();
        products = products.filter(
            (p: any) =>
                localize(p.name).toLowerCase().includes(query) ||
                p.sku?.toLowerCase().includes(query) ||
                p.slug?.toLowerCase().includes(query),
        );
    }

    // Apply attribute filters
    products = filterProductsByAttributes(products, activeFilters.value);

    return products;
});

// Format currency
const formatCurrencyHelper = (amount: number | string | null | undefined): string => {
    return formatCurrency(
        amount,
        props.currencySymbol ?? '€',
    );
};

// Quantity management
const getQuantity = (productId: number): number => {
    return productQuantities.value[productId] || 1;
};

const setQuantity = (productId: number, quantity: number) => {
    productQuantities.value[productId] = Math.max(1, quantity);
};

const incrementQuantity = (productId: number) => {
    productQuantities.value[productId] =
        (productQuantities.value[productId] || 1) + 1;
};

const decrementQuantity = (productId: number) => {
    const current = productQuantities.value[productId] || 1;
    if (current > 1) {
        productQuantities.value[productId] = current - 1;
    }
};

// Filter management
const isFilterActive = (key: string, value: string): boolean => {
    return activeFilters.value[key]?.includes(value) ?? false;
};

const toggleFilterValue = (key: string, value: string) => {
    if (!activeFilters.value[key]) {
        activeFilters.value[key] = [];
    }
    const index = activeFilters.value[key].indexOf(value);
    if (index > -1) {
        activeFilters.value[key].splice(index, 1);
    } else {
        activeFilters.value[key].push(value);
    }
};

const clearAllFilters = () => {
    activeFilters.value = {};
};

// Add item
const addItem = (product: ProductWithPricing, quantity: number) => {
    emit('add-item', product, quantity);
    productQuantities.value[product.id] = 1;
};

watch(
    () => props.category?.id,
    () => {
        searchQuery.value = '';
        activeFilters.value = {};
        productQuantities.value = {};
        showCustomProductForm.value = false;
    }
);

// Reset state when sheet closes
watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) {
            searchQuery.value = '';
            activeFilters.value = {};
            productQuantities.value = {};
            showCustomProductForm.value = false;
        }
    },
);

// Get price display value
const getProductPrice = (product: ProductWithPricing): number | null => {
    if (product.price) {
        if (typeof product.price === 'number') {
            return product.price;
        }
        // Handle object with unit_price or amount
        const p = product.price as any;
        return p.unit_price ?? p.amount ?? null;
    }
    return null;
};

// Check if this is a virtual/custom products category
const isCustomProductsCategory = computed(() => {
    return props.category?.is_virtual === true || props.category?.slug === 'custom-products';
});

// Handle custom product creation
const onCustomProductCreated = (product: any) => {
    showCustomProductForm.value = false;
    emit('custom-product-created', product);
    // Immediately add it with quantity 1
    emit('add-item', product, 1);
};
</script>

<template>
    <Sheet :open="open" @update:open="(value) => emit('update:open', value)">
        <SheetContent side="right" class="w-full sm:max-w-6xl">
            <SheetHeader>
                <SheetTitle>{{ t('offers.selectProducts') }} —
                    {{ category ? localize(category.name) : '' }}</SheetTitle>
                <SheetDescription>{{
                    t('offers.selectProductsFromCategory')
                }}</SheetDescription>
            </SheetHeader>

            <div class="flex min-h-0 flex-1 flex-col px-4 py-4">
                <div class="shrink-0 space-y-4">
                    <Input v-model="searchQuery"
                        :placeholder="t('offers.searchProductsOrSku')" />

                    <!-- Attribute Filters -->
                    <div v-if="categoryAttributes.length && !loading" class="space-y-2">
                        <div v-for="attr in categoryAttributes" :key="attr.key"
                            class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-medium text-muted-foreground">{{ attr.name }}:</span>
                            <Badge v-for="value in attr.values" :key="value" :variant="isFilterActive(attr.key, value)
                                ? 'default'
                                : 'secondary'
                                " class="cursor-pointer" @click="toggleFilterValue(attr.key, value)">
                                {{ value }}
                            </Badge>
                        </div>
                        <Button v-if="Object.keys(activeFilters).length" @click="clearAllFilters" variant="ghost"
                            size="sm" class="h-auto px-2 py-1 text-xs">
                            {{ t('offers.resetFilters') }}
                        </Button>
                    </div>
                </div>

                <ScrollArea class="h-[calc(100vh-250px)] mt-4 min-h-0 flex-1">
                    <!-- Custom Product Inline Form (for virtual/custom category) -->
                    <div v-if="isCustomProductsCategory && canCreateCustomProducts" class="px-4 pt-4">
                        <div v-if="!showCustomProductForm" class="mb-4">
                            <Button
                                variant="outline"
                                class="w-full border-dashed border-primary/50 hover:border-primary hover:bg-primary/5"
                                @click="showCustomProductForm = true"
                            >
                                <PlusIcon class="mr-2 h-4 w-4" />
                                {{ t('offers.addCustomProduct') }}
                            </Button>
                        </div>
                        <div v-else class="mb-4">
                            <CustomProductInlineForm
                                @created="onCustomProductCreated"
                                @cancel="showCustomProductForm = false"
                            />
                        </div>
                    </div>

                    <!-- Loading Skeletons -->
                    <div v-if="loading" class="grid-auto-fit-3 gap-6 p-4">
                        <ProductCardSkeleton v-for="i in 6" :key="i" />
                    </div>

                    <div v-else class="grid-auto-fit-3 gap-6 p-4">
                        <Card v-for="p in filteredProducts" :key="p.id"
                            class="group cursor-pointer overflow-hidden transition-all duration-200 ease-in-out hover:scale-[1.02] hover:bg-muted/30 hover:shadow-lg">
                            <CardContent class="p-0">
                                <!-- Product Image -->
                                <div
                                    class="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br from-muted/50 to-muted/20">
                                    <img v-if="p.image_path || p.main_image_path" :src="(p.image_path ||
                                        p.main_image_path) ??
                                        undefined
                                        " :alt="localize(p.name)"
                                        class="h-full w-full object-cover transition-transform duration-200 group-hover:scale-105"
                                        @error="
                                            (e) => {
                                                const img =
                                                    e.target as HTMLImageElement;
                                                if (img)
                                                    img.style.display = 'none';
                                            }
                                        " />
                                    <div v-else class="flex flex-col items-center justify-center text-muted-foreground">
                                        <Package class="mb-2 h-12 w-12" />
                                        <span class="text-sm font-medium">{{
                                            localize(p.name)
                                        }}</span>
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent">
                                    </div>
                                    <div class="absolute right-2 bottom-2 left-2">
                                        <h3 class="truncate text-sm font-semibold text-white">
                                            {{ localize(p.name) }}
                                        </h3>
                                        <p v-if="p.sku" class="truncate text-xs text-white/80">
                                            {{ p.sku }}
                                        </p>
                                        <p v-else class="truncate text-xs text-white/80">
                                            {{ p.slug }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Product Info -->
                                <div class="space-y-4 p-4">
                                    <!-- Variant Details -->
                                    <div class="space-y-2">
                                        <div class="min-w-0 w-full">
                                            <p class="truncate text-sm font-semibold text-foreground">
                                                {{ localize(p.name) }}
                                            </p>
                                            <div class="mt-1 flex items-center gap-2">
                                                <p v-if="p.sku" class="font-mono text-xs text-muted-foreground">
                                                    {{ t('catalog.sku') }}: {{ p.sku }}
                                                </p>
                                            </div>
                                            <p v-if="getProductPrice(p)"
                                                class="mt-2 text-lg font-bold text-primary whitespace-nowrap">
                                                {{ formatCurrencyHelper(getProductPrice(p)) }}
                                                <span v-if="p.uom" class="text-xs font-normal text-muted-foreground">
                                                    / {{ formatUom(typeof p.uom === 'string' ? p.uom : p.uom.code, true)
                                                    }}
                                                </span>
                                            </p>
                                        </div>

                                        <!-- Variant Attributes -->
                                        <div v-if="
                                            ((p.attribute_options && p.attribute_options.length > 0) ||
                                                (p.selected_options && p.selected_options.length > 0)) &&
                                            (!p.category_attributes || p.category_attributes.length === 0)
                                        " class="flex flex-col gap-1.5 items-start">
                                            <span v-for="(option, idx) in (p.attribute_options || p.selected_options)"
                                                :key="idx"
                                                class="inline-flex items-center rounded-full border border-primary/20 bg-primary/10 px-2 py-0.5 text-xs font-medium text-primary">
                                                <span v-if="option.attribute?.name" class="mr-1 opacity-70">{{
                                                    option.attribute.name }}:</span>
                                                {{ option.label ?? option.value_numeric ?? option.value }}
                                            </span>
                                        </div>

                                        <!-- Category Attributes -->
                                        <div v-if="
                                            p.category_attributes &&
                                            p.category_attributes.length > 0
                                        " class="space-y-1.5 border-t border-border/30 pt-2">
                                            <div v-for="(
attr, idx
                                                ) in p.category_attributes.filter(
    (a: any) =>
        a.visible &&
        a.value_default !==
        null &&
        a.value_default !==
        undefined,
)" :key="idx" class="flex items-center justify-between text-xs">
                                                <span class="font-medium text-muted-foreground">{{
                                                    localizeLabel(attr.name) }}:</span>
                                                <span class="font-semibold text-foreground">
                                                    {{ attr.value_default
                                                    }}{{
                                                        attr.unit
                                                            ? ` ${attr.unit}`
                                                            : ''
                                                    }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Quantity Controls & Add Button -->
                                        <div
                                            class="flex items-center justify-between gap-3 border-t border-border/50 pt-3">
                                            <div class="flex items-center gap-1.5">
                                                <Button type="button" size="icon" variant="outline"
                                                    class="h-8 w-8 shrink-0" @click.stop="
                                                        decrementQuantity(p.id)
                                                        ">
                                                    <Minus class="h-4 w-4" />
                                                </Button>
                                                <Input type="number" min="1" class="h-8 w-16 text-center"
                                                    :model-value="getQuantity(p.id)" @update:model-value="
                                                        (
                                                            v:
                                                                | string
                                                                | number
                                                                | null
                                                                | undefined,
                                                        ) =>
                                                            setQuantity(
                                                                p.id,
                                                                Number(v || 1),
                                                            )
                                                    " @click.stop />
                                                <Button type="button" size="icon" variant="outline"
                                                    class="h-8 w-8 shrink-0" @click.stop="
                                                        incrementQuantity(p.id)
                                                        ">
                                                    <PlusIcon class="h-4 w-4" />
                                                </Button>
                                            </div>
                                            <Button type="button" size="sm" variant="default" class="px-4 font-medium"
                                                @click.stop="
                                                    addItem(p, getQuantity(p.id))
                                                    ">
                                                <PlusIcon class="mr-1.5 h-4 w-4" />
                                                {{ t('common.add') }}
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <div v-if="!filteredProducts.length"
                            class="col-span-full py-6 text-center text-sm text-muted-foreground">
                            {{ t('offers.noProductsFound') }}
                        </div>
                    </div>
                </ScrollArea>
            </div>

            <SheetFooter class="flex justify-end border-t pt-4">
                <Button variant="outline" @click="emit('update:open', false)">{{
                    t('common.close')
                }}</Button>
            </SheetFooter>
        </SheetContent>
    </Sheet>
</template>

<style scoped>
.grid-auto-fit-3 {
    display: grid;
    gap: 1.5rem;
    grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
}
</style>
