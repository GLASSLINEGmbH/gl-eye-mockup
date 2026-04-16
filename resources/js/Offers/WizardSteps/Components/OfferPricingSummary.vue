<script setup lang="ts">
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Button } from '@/shared/components/ui/button';
import { Separator } from '@/shared/components/ui/separator';
import { useLocale } from '@/shared/composables/useLocale';
import { formatCurrency, formatNumber } from '@/shared/lib/formatters';
import { computed, ref, watch } from 'vue';

export interface OfferTotals {
    itemsSubtotal: number;
    subtotal: number;
    totalDiscountAmount: number;
    vatRate: number;
    vatAmount: number;
    total: number;
    transport: number;
    packaging: number;
}

interface Props {
    itemsCount: number;
    offerTotals?: OfferTotals;
    customerDiscountPercent?: number;
    currencyCode?: string | null;
    currencySymbol?: string | null;
    readOnly?: boolean;
    initialGlobalDiscount?: number;
    packagingCost?: number;
    deliveryCost?: number;
}

const props = withDefaults(defineProps<Props>(), {
    itemsCount: 0,
    offerTotals: () => ({
        itemsSubtotal: 0,
        subtotal: 0,
        totalDiscountAmount: 0,
        vatRate: 19,
        vatAmount: 0,
        total: 0,
        transport: 0,
        packaging: 0,
    }),
    customerDiscountPercent: 0,
    currencyCode: 'EUR',
    currencySymbol: '€',
    readOnly: false,
    initialGlobalDiscount: 0,
    packagingCost: 0,
    deliveryCost: 0,
});

const emit = defineEmits<{
    (e: 'update-global-discount', percent: number): void;
    (e: 'update-packaging-cost', value: number): void;
    (e: 'update-delivery-cost', value: number): void;
}>();

const { t } = useLocale();

const manualGlobalDiscountPercent = ref(props.initialGlobalDiscount ?? 0);
const isEditingCosts = ref(false);
const localPackagingCost = ref(props.packagingCost ?? 0);
const localDeliveryCost = ref(props.deliveryCost ?? 0);

// Sync with prop if it changes externally
watch(() => props.initialGlobalDiscount, (newVal) => {
    if (newVal !== undefined && newVal !== manualGlobalDiscountPercent.value) {
        manualGlobalDiscountPercent.value = newVal;
    }
});

watch(() => props.packagingCost, (newVal) => {
    if (newVal !== undefined && newVal !== localPackagingCost.value) {
        localPackagingCost.value = newVal;
    }
});

watch(() => props.deliveryCost, (newVal) => {
    if (newVal !== undefined && newVal !== localDeliveryCost.value) {
        localDeliveryCost.value = newVal;
    }
});

// Format currency
const formatCurrencyHelper = (amount: number | string | null | undefined): string => {
    return formatCurrency(
        amount,
        props.currencySymbol ?? '€',
    );
};

// Calculate discount amount on items subtotal
const itemsSubtotalDiscountAmount = computed(() => {
    const itemsSubtotal = props.offerTotals?.itemsSubtotal ?? 0;
    const customerDisc = props.customerDiscountPercent ?? 0;
    const manualDisc = manualGlobalDiscountPercent.value;

    if (itemsSubtotal <= 0) {
        return 0;
    }

    // Logic: Either Customer Discount OR Global Discount. Never both.
    const effectiveGlobalDiscount = customerDisc > 0 ? customerDisc : manualDisc;

    if (effectiveGlobalDiscount > 0) {
        const factor = 1 - (effectiveGlobalDiscount / 100);
        const finalPrice = itemsSubtotal * factor;
        const totalDiscountAmount = itemsSubtotal - finalPrice;
        return Math.round(totalDiscountAmount * 100) / 100;
    }

    return 0;
});

// Watch manual global discount
watch(manualGlobalDiscountPercent, (value) => {
    emit('update-global-discount', value);
});

// Watch packaging and delivery costs
watch(localPackagingCost, (value) => {
    emit('update-packaging-cost', value);
});

watch(localDeliveryCost, (value) => {
    emit('update-delivery-cost', value);
});

// Watch customer discount to reset manual discount if it appears
watch(() => props.customerDiscountPercent, (newVal) => {
    if (newVal > 0 && manualGlobalDiscountPercent.value > 0) {
        manualGlobalDiscountPercent.value = 0;
        emit('update-global-discount', 0);
    }
});
</script>

<template>
    <div v-if="itemsCount > 0" class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-8 min-w-0">
        <!-- Spacing for left side or optional notes -->
        <div class="hidden md:block"></div>

        <div class="space-y-4">
            <!-- Customer Discount Display -->
            <div v-if="customerDiscountPercent > 0"
                class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 mb-3 flex items-center justify-between">
                <div class="flex flex-col">
                    <span
                        class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-400">
                        {{ t('offers.customerDiscount') }}
                    </span>
                    <span class="text-[10px] text-emerald-600/70 dark:text-emerald-400/70 font-semibold">
                        {{ t('offers.appliedAutomatically') }}
                    </span>
                </div>
                <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">
                    {{ customerDiscountPercent }}%
                </span>
            </div>

            <!-- Global Discount Section (Only visible if no customer discount) -->
            <div v-if="!readOnly && (!props.customerDiscountPercent || props.customerDiscountPercent === 0)"
                class="p-4 rounded-2xl bg-zinc-500/5 dark:bg-white/5 border border-zinc-200 dark:border-white/5 space-y-3">
                <div class="flex items-center justify-between">
                    <Label for="manual-global-discount"
                        class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">
                        {{ t('offers.globalDiscount') }}
                    </Label>
                    <div class="flex items-center gap-2">
                        <Input id="manual-global-discount" type="number" min="0" max="99" step="1"
                            v-model.number="manualGlobalDiscountPercent" placeholder="0"
                            class="h-9 w-20 bg-white dark:bg-zinc-950 border-zinc-200 dark:border-white/10 rounded-lg text-xs font-bold text-zinc-900 dark:text-white" />
                        <span class="text-xs font-bold text-zinc-500">%</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4 px-2">
                <!-- Items Subtotal -->
                <div class="flex items-center justify-between group/price">
                    <span
                        class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 group-hover/price:text-zinc-400 transition-colors">
                        {{ t('offers.itemsSubtotal') }}
                    </span>
                    <span class="text-[13px] font-bold text-zinc-900 dark:text-white/90">{{
                        formatCurrencyHelper(props.offerTotals?.itemsSubtotal ?? 0) }}</span>
                </div>

                <!-- Discount (if applicable) -->
                <div v-if="itemsSubtotalDiscountAmount > 0" class="flex items-center justify-between">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500">
                        {{ t('offers.discount') }}
                        <span v-if="customerDiscountPercent > 0" class="ml-1">({{ customerDiscountPercent }}%)</span>
                        <span v-else-if="manualGlobalDiscountPercent > 0" class="ml-1">({{ manualGlobalDiscountPercent }}%)</span>
                    </span>
                    <span class="text-[13px] font-bold text-emerald-600 dark:text-emerald-400">
                        -{{ formatCurrencyHelper(itemsSubtotalDiscountAmount) }}
                    </span>
                </div>

                <div class="h-px bg-zinc-200 dark:bg-white/5 w-full"></div>

                <!-- Transport & Packaging Section (Unified with Toggle) -->
                <div v-if="!readOnly">
                    <!-- Editable State -->
                    <div v-if="isEditingCosts"
                        class="p-4 rounded-2xl bg-zinc-500/5 dark:bg-white/5 border border-zinc-200 dark:border-white/5 space-y-3">
                        <div class="flex items-center justify-between">
                            <Label for="delivery-cost"
                                class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">
                                {{ t('offers.transport') }}
                            </Label>
                            <div class="flex items-center gap-2">
                                <Input id="delivery-cost" type="number" min="0" max="999999.99" step="0.01"
                                    v-model.number="localDeliveryCost" placeholder="0.00"
                                    class="h-9 w-28 bg-white dark:bg-zinc-950 border-zinc-200 dark:border-white/10 rounded-lg text-xs font-bold text-zinc-900 dark:text-white text-right" />
                                <span class="text-xs font-bold text-zinc-500">{{ props.currencySymbol }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <Label for="packaging-cost"
                                class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">
                                {{ t('offers.packaging') }}
                            </Label>
                            <div class="flex items-center gap-2">
                                <Input id="packaging-cost" type="number" min="0" max="999999.99" step="0.01"
                                    v-model.number="localPackagingCost" placeholder="0.00"
                                    class="h-9 w-28 bg-white dark:bg-zinc-950 border-zinc-200 dark:border-white/10 rounded-lg text-xs font-bold text-zinc-900 dark:text-white text-right" />
                                <span class="text-xs font-bold text-zinc-500">{{ props.currencySymbol }}</span>
                            </div>
                        </div>
                        <div class="flex justify-end pt-2">
                            <Button @click="isEditingCosts = false" size="sm" 
                                class="h-8 px-6 bg-primary text-primary-foreground hover:bg-primary/90 transition-all hover:scale-105 active:scale-95 shadow-sm hover:shadow-md">
                                {{ t('common.close') }}
                            </Button>
                        </div>
                    </div>

                    <!-- Display State (Clickable to Edit) -->
                    <div v-else @click="isEditingCosts = true"
                        class="cursor-pointer hover:bg-zinc-500/5 dark:hover:bg-white/5 rounded-lg p-2 -mx-2 transition-colors space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500">{{
                                t('offers.transport') }}</span>
                            <span class="text-[13px] font-bold text-zinc-600 dark:text-zinc-400">{{
                                formatCurrencyHelper(props.offerTotals?.transport ?? 0)
                            }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500">{{
                                t('offers.packaging') }}</span>
                            <span class="text-[13px] font-bold text-zinc-600 dark:text-zinc-400">{{
                                formatCurrencyHelper(props.offerTotals?.packaging ?? 0)
                            }}</span>
                        </div>
                    </div>
                </div>

                <!-- Read-only Display -->
                <div v-else class="space-y-2">
                    <div v-if="props.offerTotals && typeof props.offerTotals.transport === 'number' && props.offerTotals.transport > 0"
                        class="flex items-center justify-between">
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500">{{
                            t('offers.transport') }}</span>
                        <span class="text-[13px] font-bold text-zinc-600 dark:text-zinc-400">{{
                            formatCurrencyHelper(props.offerTotals.transport)
                        }}</span>
                    </div>
                    <div v-if="props.offerTotals && typeof props.offerTotals.packaging === 'number' && props.offerTotals.packaging > 0"
                        class="flex items-center justify-between">
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500">{{
                            t('offers.packaging') }}</span>
                        <span class="text-[13px] font-bold text-zinc-600 dark:text-zinc-400">{{
                            formatCurrencyHelper(props.offerTotals.packaging)
                        }}</span>
                    </div>
                </div>

                <div class="h-px bg-zinc-200 dark:bg-white/5 w-full"></div>

                <!-- Taxes -->
                <div class="flex items-center justify-between">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500">
                        {{ t('offers.vat') }} ({{ formatNumber(props.offerTotals?.vatRate ?? 19, 0) }}%)
                    </span>
                    <span class="text-[13px] font-bold text-zinc-600 dark:text-zinc-400">{{
                        formatCurrencyHelper(props.offerTotals?.vatAmount ?? 0)
                    }}</span>
                </div>

                <div class="pt-4 border-t border-zinc-200 dark:border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black uppercase tracking-[0.3em] text-primary">{{
                                t('offers.total') }}</span>
                            <span class="text-[8px] font-bold text-zinc-600 uppercase tracking-widest mt-0.5">{{ t('offers.includeAllLevies') }}</span>
                        </div>
                        <span class="text-2xl font-black text-zinc-950 dark:text-white tracking-tighter">{{
                            formatCurrencyHelper(props.offerTotals?.total ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Hide native number input spinners for cleaner UI */
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield;
    appearance: textfield;
}
</style>
