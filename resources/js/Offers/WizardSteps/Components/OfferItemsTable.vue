<script setup lang="ts">
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/shared/components/ui/table';
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { useLocale } from '@/shared/composables/useLocale';
import { useOfferAttributes } from '../../Composables/useOfferAttributes';
import {
    calculateEffectiveDiscount,
    calculateItemLineTotal,
    calculateTotalMeters,
} from '../../Utils/offerCalculations';
import { formatUom } from '../../Utils/offerFormatting';
import { formatCurrency, formatNumber, formatPercentage } from '@/shared/lib/formatters';
import {
    FlexRender,
    getCoreRowModel,
    useVueTable,
    type ColumnDef,
} from '@tanstack/vue-table';
import { Minus, Package, Plus as PlusIcon, ImageIcon } from 'lucide-vue-next';
import { computed, h } from 'vue';
import type { OfferItemForm } from '../../Types';

// Define Props
interface Props {
    items: OfferItemForm[];
    customerDiscountPercent?: number;
    globalDiscountPercent?: number;
    currencySymbol?: string | null;
    isReadOnly?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    items: () => [],
    customerDiscountPercent: 0,
    globalDiscountPercent: 0,
    currencySymbol: '€',
    isReadOnly: false,
});

const emit = defineEmits<{
    (e: 'update-quantity', item: OfferItemForm, quantity: number): void;
    (e: 'remove-item', item: OfferItemForm): void;
}>();

const { t, localize } = useLocale();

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
    let items = props.items;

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

const columns = computed<ColumnDef<OfferItemForm>[]>(() => {
    const cols: ColumnDef<OfferItemForm>[] = [
        {
            accessorKey: 'position',
            header: () => t('offers.position'),
            size: 50,
            cell: ({ row }) => {
                return (row.index || 0) + 1;
            },
        },
        {
            accessorKey: 'image',
            header: () => t('catalog.image'), // Or '' for icon only
            size: 120,
            cell: ({ row }) => {
                const variant = (row.original as any).variant;
                const imagePath = variant?.image_path || variant?.product?.main_image || variant?.product?.image_url;
                
                if (imagePath) {
                    return h('div', { class: 'h-20 w-20 rounded-lg overflow-hidden bg-white dark:bg-zinc-800 shrink-0' }, [
                        h('img', { 
                            src: imagePath, 
                            alt: 'Product Image',
                            class: 'w-full h-full object-contain transform scale-[3.5]' 
                        })
                    ]);
                }
                
                return h('div', { class: 'h-20 w-20 rounded-lg flex items-center justify-center bg-zinc-50 dark:bg-zinc-800/50 shrink-0' }, [
                    h(ImageIcon, { class: 'h-8 w-8 text-zinc-300 dark:text-zinc-600' })
                ]);
            },
        },
        {
            accessorKey: 'sku',
            header: () => t('offers.itemNumber'),
            size: 110,
            cell: ({ row }) => {
                return (row.original as any).variant?.sku || row.original.variant?.sku || '-';
            },
        },
        {
            accessorKey: 'description',
            header: () => t('common.labels.description'),
            size: 350,
            cell: () => '', // Rendering is done in template
        },
        {
            accessorKey: 'quantity',
            header: () => t('offers.quantity'),
            size: 100,
            cell: ({ row }) => {
                if (!row?.original) return '-';
                try {
                    const quantityValue = row.original.quantity;
                    const quantity = Number.isInteger(quantityValue)
                        ? quantityValue.toString()
                        : formatNumber(quantityValue, 2);
                    
                    if (props.isReadOnly) {
                        return quantity;
                    }
                    return ''; // Logic handled in template for editable
                } catch {
                    return '-';
                }
            },
        },
        {
            accessorKey: 'meter',
            header: () => t('offers.meter'),
            size: 100,
            cell: ({ row }) => {
                if (!row?.original) return '-';
                try {
                    // Determine total meters if applicable
                    const totalMeters = calculateTotalMeters(row.original as any);
                    if (totalMeters === null) return '-';

                    const uomDisplay = formatUom((row.original as any).variant?.uom || row.original.uom, false, true);
                    if (!uomDisplay) return '-';

                    return `${formatNumber(totalMeters, 0)} ${uomDisplay}`;
                } catch {
                    return '-';
                }
            },
        },
        {
            accessorKey: 'unit_price',
            header: () => t('offers.pricePerUom'),
            size: 110,
            cell: ({ row }) => {
                if (!row?.original) return '-';
                try {
                    const item = row.original as any;
                    const variant = item.variant;

                    // Check item.unit_price first, then fallback to variant.price
                    const unitPrice = Number(item.unit_price)
                        || (variant?.price ? (Number(variant.price.unit_price) || Number(variant.price.amount) || Number(variant.price)) : 0)
                        || 0;


                    if (!unitPrice || unitPrice === 0) {
                        return '-';
                    }

                    const uom = variant?.uom || item.uom;
                    const uomDisplay = formatUom(uom, true);
                    if (!uomDisplay) {
                        return formatCurrencyHelper(unitPrice);
                    }

                    return `${formatCurrencyHelper(unitPrice)} / ${uomDisplay}`;
                } catch (err) {
                    return '-';
                }
            },
        },
        {
            accessorKey: 'discount',
            header: () => t('offers.discount'),
            size: 130,
            cell: ({ row }) => {
                if (!row?.original) return '-';
                try {
                    const item = row.original as any;
                    const itemDiscount = Number(item.discount || 0);
                    const customerDiscount = props.customerDiscountPercent || 0;
                    const manualDiscount = props.globalDiscountPercent || 0;

                    const effectiveDiscount = calculateEffectiveDiscount(itemDiscount, customerDiscount, manualDiscount);

                    if (effectiveDiscount <= 0) return h('span', { class: 'text-zinc-500/50' }, '—');

                    // Calculate base total to find discount amount
                    const quantity = Number(item.quantity) || 0;
                    const variant = item.variant || {};
                    const unitPrice = Number(item.unit_price)
                        || (variant?.price ? (Number(variant.price.unit_price) || Number(variant.price.amount) || Number(variant.price)) : 0)
                        || 0;

                    const uom = typeof variant.uom === 'string' ? variant.uom : (variant.uom?.code || item.uom);
                    let baseTotal = 0;
                    if (uom === 'm' || uom === 'M' || uom === 'lfdm') {
                        const totalMeters = calculateTotalMeters(item);
                        baseTotal = (totalMeters ?? quantity) * unitPrice;
                    } else {
                        baseTotal = quantity * unitPrice;
                    }

                    const discountAmount = Math.round(baseTotal * (effectiveDiscount / 100) * 100) / 100;

                    return h('div', { class: 'flex flex-col gap-0.5 items-end whitespace-nowrap' }, [
                        h('span', { class: 'text-sm font-bold text-destructive flex items-center gap-1' }, [
                            h('span', {}, formatPercentage(effectiveDiscount, 1)),
                        ]),
                        h('span', { class: 'text-[10px] font-medium text-muted-foreground tabular-nums' }, `(-${formatCurrencyHelper(discountAmount)})`)
                    ]);
                } catch {
                    return '-';
                }
            },
        },
        {
            accessorKey: 'line_total',
            header: () => t('offers.amount'),
            size: 130,
            cell: ({ row }) => {
                if (!row?.original) return '-';
                try {
                    const item = row.original as any;
                    const priceObj = item.variant?.price;

                    // Check item.unit_price first, then fallback to variant.price
                    const unitPrice = Number(item.unit_price)
                        || (typeof priceObj === 'number' ? priceObj : (priceObj?.unit_price ?? priceObj?.amount ?? 0))
                        || 0;

                    const itemWithPrice = {
                        ...item,
                        unit_price: unitPrice
                    };

                    const customerDisc = props.customerDiscountPercent ?? 0;
                    const manualDisc = props.globalDiscountPercent ?? 0;

                    const total = calculateItemLineTotal(itemWithPrice, customerDisc, manualDisc);
                    return h('span', { class: 'text-right block font-bold text-foreground' }, formatCurrencyHelper(total));
                } catch {
                    return '-';
                }
            },
        },
    ];

    if (!props.isReadOnly) {
        cols.push({
            id: 'actions',
            header: '',
            size: 60,
        });
    }

    return cols;
});

const table = useVueTable({
    get data() {
        return currentItems.value;
    },
    get columns() {
        return columns.value;
    },
    getCoreRowModel: getCoreRowModel(),
});

</script>

<template>
    <div v-if="currentItems.length > 0"
        class="grid grid-cols-[minmax(0,1fr)] overflow-hidden relative rounded-3xl border border-zinc-200 dark:border-white/5 bg-zinc-100/30 dark:bg-zinc-900/30 shadow-2xl">
        <div
            class="px-6 py-5 border-b border-zinc-200 dark:border-white/5 bg-zinc-500/5 dark:bg-white/5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">{{ t('offers.items') }}
                </h4>
                <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[10px] font-black">{{
                    currentItems.length }} {{ t('offers.units.positions') }}</span>
            </div>
        </div>

        <ScrollArea class="w-full">
            <table class="caption-bottom text-sm relative min-w-full border-collapse text-left">
                <TableHeader>
                    <TableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id"
                        class="hover:bg-transparent border-zinc-200 dark:border-white/5">
                        <TableHead v-for="header in headerGroup.headers" :key="header.id" :colspan="header.colSpan"
                            :class="{
                                'text-right pr-6': ['unit_price', 'discount', 'line_total'].includes(header.column.id),
                                'text-left px-6': !['unit_price', 'discount', 'line_total'].includes(header.column.id),
                            }"
                            class="h-14 text-[10px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-600">
                            <FlexRender v-if="!header.isPlaceholder" :render="header.column.columnDef.header"
                                :props="header.getContext()" />
                        </TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <template v-for="row in table.getRowModel().rows" :key="row.id">
                        <TableRow
                            class="hover:bg-zinc-500/5 dark:hover:bg-white/5 border-zinc-200 dark:border-white/5 group transition-colors">
                            <TableCell v-for="cell in row.getVisibleCells()" :key="cell.id" :class="{
                                'text-right pr-6': ['unit_price', 'discount', 'line_total'].includes(cell.column.id),
                                'text-left px-6': !['unit_price', 'discount', 'line_total'].includes(cell.column.id),
                            }" class="py-5 text-zinc-600 dark:text-zinc-400">
                                
                                <!-- Description column -->
                                <template v-if="cell.column.id === 'description'">
                                    <div class="flex items-start gap-3 whitespace-normal min-w-[300px]">
                                        <div class="min-w-0 flex-1 space-y-1 text-sm">
                                            <div
                                                class="font-bold text-zinc-900 dark:text-white/90 group-hover:text-primary transition-colors break-words leading-snug">
                                                {{ localize((row.original.variant as any)?.name ||
                                                    (row.original.variant as any)?.description || '') }}
                                            </div>
                                            <div class="space-y-0.5 text-xs text-zinc-500">
                                                <div v-if="getDeliveryLengthValue(row.original as any)"
                                                    class="inline-flex items-center px-2 py-0.5 rounded bg-zinc-500/5 dark:bg-white/5 border border-zinc-200 dark:border-white/5 text-[9px] font-bold text-zinc-500 mr-2 capitalize">
                                                    {{
                                                        getDeliveryLengthAttributeName(
                                                            row.original as any,
                                                        )
                                                    }}:
                                                    {{
                                                        getDeliveryLengthValue(row.original as any)
                                                    }}{{ String(getDeliveryLengthValue(row.original as
                                                        any)).toLowerCase().includes('mm') ? '' : ' mm' }}
                                                </div>
                                                <template v-if="row.original">
                                                    <div v-for="(attr, attrIndex) in getAllAttributes(row.original as any)"
                                                        :key="`attr-${attrIndex}-${attr.label}`"
                                                        class="inline-flex items-center px-2 py-0.5 rounded bg-zinc-500/5 dark:bg-white/5 border border-zinc-200 dark:border-white/5 text-[9px] font-bold text-zinc-500 mr-2 capitalize">
                                                        {{ attr.label }}:
                                                        {{ attr.value }}
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                
                                <!-- Quantity column -->
                                <template v-else-if="cell.column.id === 'quantity'">
                                    <template v-if="!isReadOnly">
                                        <div class="flex items-center gap-1.5">
                                            <Button type="button" size="icon" variant="outline"
                                                class="h-8 w-8 rounded-lg border-zinc-200 dark:border-white/10 bg-zinc-500/5 dark:bg-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 hover:border-zinc-300 dark:hover:border-white/20"
                                                @click="emit('update-quantity', row.original, (row.original.quantity || 1) - 1)">
                                                <Minus class="h-3 w-3" />
                                            </Button>
                                            <Input type="number" min="0.01" step="0.01"
                                                class="h-8 w-16 text-center rounded-lg border-zinc-200 dark:border-white/10 bg-zinc-500/5 dark:bg-white/5 text-zinc-900 dark:text-white font-semibold focus:border-primary/50 focus:ring-primary/20"
                                                :model-value="row.original.quantity" @update:model-value="
                                                    (v) =>
                                                        emit('update-quantity',
                                                            row.original,
                                                            Number(v || 1),
                                                        )
                                                " />
                                            <Button type="button" size="icon" variant="outline"
                                                class="h-8 w-8 rounded-lg border-zinc-200 dark:border-white/10 bg-zinc-500/5 dark:bg-white/5 hover:bg-zinc-100 dark:hover:bg-white/10 hover:border-zinc-300 dark:hover:border-white/20"
                                                @click="emit('update-quantity', row.original, (row.original.quantity || 0) + 1)">
                                                <PlusIcon class="h-3 w-3" />
                                            </Button>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                                    </template>
                                </template>
                                
                                <!-- Actions column -->
                                <template v-else-if="cell.column.id === 'actions'">
                                    <Button type="button" variant="ghost" size="icon"
                                        class="h-8 w-8 text-red-400 hover:text-red-300 hover:bg-red-500/10"
                                        @click="emit('remove-item', row.original)">
                                        <Minus class="h-4 w-4" />
                                    </Button>
                                </template>
                                
                                <!-- Default columns -->
                                <template v-else>
                                    <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                                </template>
                            </TableCell>
                        </TableRow>
                    </template>
                </TableBody>
            </table>
            <ScrollBar orientation="horizontal" />
        </ScrollArea>
    </div>
    <div v-else
        class="relative rounded-3xl border border-zinc-200 dark:border-white/5 bg-zinc-100/30 dark:bg-zinc-900/30 shadow-2xl overflow-hidden">
        <div class="text-center py-16 text-zinc-400 dark:text-zinc-500">
            <Package class="h-16 w-16 mx-auto mb-4 text-zinc-700" />
            <p class="text-sm font-semibold">{{ t('offers.noPositionsAddedYet') }}</p>
            <p class="text-xs text-zinc-600 mt-2">{{ t('offers.messages.selectCategoryToAdd') }}</p>
        </div>
    </div>
</template>

<style scoped>
.item-row {
    transition: background-color 0.3s ease;
}
</style>
