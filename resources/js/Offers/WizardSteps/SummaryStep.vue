<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Building, Package, FileText, Send, Download, CheckCircle, ChevronLeft, CreditCard, MapPin, Loader2, ImageIcon } from 'lucide-vue-next';
import { computed, h, ref, watch } from 'vue';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter } from '@/shared/components/ui/dialog';
import apiClient from '@/shared/lib/apiClient';
import { confirm, unconfirm, pdf as pdfRoute } from '@/routes/api/offers';
import { useLocale } from '@/shared/composables/useLocale';
import { usePage } from '@inertiajs/vue3';
import { useToast } from '@/shared/composables/useToast';
import type { OfferItemForm } from '../Types';
import { formatCurrency, formatNumber, formatPercentage } from '@/shared/lib/formatters';
import { useOfferAttributes } from '../Composables/useOfferAttributes';
import { useOfferTotals } from '../Composables/useOfferTotals';
import OfferPricingSummary from './Components/OfferPricingSummary.vue';
import OfferItemsTable from './Components/OfferItemsTable.vue';

interface Props {
    offerId?: number | null;
    customerId?: number | null;
    systemId?: number | null;
    title?: string | null;
    items?: OfferItemForm[];
    vatRate?: number;
    currencyCode?: string;
    currencySymbol?: string;
    countryId?: number;
    customerDiscountPercent?: number;
    globalDiscount?: number;
    isConfirmed?: boolean;
    countries?: any[];
    paymentTerms?: any[];
    deliveryTerms?: any[];
    shippingMethods?: any[];
    termsPackages?: any[];
    customers?: any[];
    systems?: any[];
    generalCategories?: any[];

    // Live term selections from wizard
    termsPackageId?: number | null;
    paymentTermTypeId?: number | null;
    deliveryTermTypeId?: number | null;
    shippingMethodTypeId?: number | null;
    packagingCost?: number;
    deliveryCost?: number;
}

const props = withDefaults(defineProps<Props>(), {
    offerId: null,
    customerId: null,
    systemId: null,
    title: null,
    items: () => [],
    vatRate: 19,
    currencyCode: 'EUR',
    currencySymbol: '€',
    customerDiscountPercent: 0,
    globalDiscount: 0,
    isConfirmed: false,
    countries: () => [],
    paymentTerms: () => [],
    deliveryTerms: () => [],
    shippingMethods: () => [],
    termsPackages: () => [],
    customers: () => [],
    systems: () => [],
    generalCategories: () => [],
    termsPackageId: null,
    paymentTermTypeId: null,
    deliveryTermTypeId: null,
    shippingMethodTypeId: null,
    packagingCost: 0,
    deliveryCost: 0,
});

const emit = defineEmits<{
    back: [];
    confirmed: [];
}>();

const { t, localize } = useLocale();
const page = usePage();
const toast = useToast();
const { getDeliveryLengthAttributeName, getAllAttributes, getDeliveryLengthValue } = useOfferAttributes();

// Get customer and system from props
// Get customer and system from props or existingOffer with multiple fallbacks
const customer = computed(() => {
    const id = props.customerId;
    if (!id) return null;

    // 1. Try to find in the provided customers list (from props)
    let found = props.customers?.find(c => Number(c.id) === Number(id));

    // 2. Try to find in the page props customers list (raw fallback)
    if (!found && page.props.customers) {
        found = (page.props.customers as any[]).find(c => Number(c.id) === Number(id));
    }

    // 3. Fallback to the eager-loaded customer in existingOffer
    if (!found && (page.props.existingOffer as any)?.customer) {
        const offerCustomer = (page.props.existingOffer as any).customer;
        // The customer might be wrapped in a {data: {...}} structure from the resource
        found = offerCustomer.data || offerCustomer;
    }

    return found;
});

const system = computed(() => {
    // Try to find in the provided systems list
    let found = props.systemId ? props.systems?.find(s => Number(s.id) === Number(props.systemId)) : null;

    // Fallback if needed (though usually systemId is enough)
    return found;
});

const generalCategory = computed(() => {
    if (!system.value?.category_id) return null;
    return props.generalCategories?.find(c => Number(c.id) === Number(system.value?.category_id));
});

// Ensure items is always a flat array
const itemsArray = computed(() => {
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

    return flattened;
});

// Name lookup helpers (matching CustomerSelectionStep)
const getCountryName = (id?: number | string) => {
    if (!id) return null;
    return props.countries?.find(c => Number(c.id) === Number(id))?.name || null;
};

const activePackage = computed(() => {
    const pkgId = props.termsPackageId || customer.value?.terms_package_id;
    if (!pkgId) return null;
    return props.termsPackages?.find(p => Number(p.id) === Number(pkgId));
});

const getTermsPackageName = (id?: number | string) => {
    if (!id) return null;
    return props.termsPackages?.find(p => Number(p.id) === Number(id))?.name || null;
};

const getPaymentTermName = (id?: number | string) => {
    if (!id) return activePackage.value?.payment_term_type?.name || null;
    return props.paymentTerms?.find(t => Number(t.id) === Number(id))?.name || activePackage.value?.payment_term_type?.name || null;
};

const getDeliveryTermName = (id?: number | string) => {
    if (!id) return activePackage.value?.delivery_term_type?.name || null;
    return props.deliveryTerms?.find(t => Number(t.id) === Number(id))?.name || activePackage.value?.delivery_term_type?.name || null;
};

const getShippingMethodName = (id?: number | string) => {
    if (!id) return activePackage.value?.shipping_method_type?.name || null;
    return props.shippingMethods?.find(m => Number(m.id) === Number(id))?.name || activePackage.value?.shipping_method_type?.name || null;
};

// Format currency helper
const formatCurrencyHelper = (amount: number | string | null | undefined): string => {
    return formatCurrency(
        amount,
        props.currencySymbol ?? '€',
    );
};

// Use unified offer totals calculation composable
const { offerTotals } = useOfferTotals({
    items: computed(() => {
        let items = props.items;
        if (items && typeof items === 'object' && !Array.isArray(items)) {
            items = Object.values(items);
        }
        if (!Array.isArray(items)) {
            items = items ? [items] : [];
        }
        return items.flat();
    }),
    customerDiscountPercent: computed(() => props.customerDiscountPercent ?? 0),
    globalDiscountPercent: computed(() => props.globalDiscount ?? 0),
    vatRate: computed(() => props.vatRate ?? 19),
    packagingCost: computed(() => props.packagingCost ?? 0),
    deliveryCost: computed(() => props.deliveryCost ?? 0),
});



const showPreview = ref(false);
const isConfirming = ref(false);
const isDownloading = ref(false);
const isUnconfirming = ref(false);

// Optimistic UI state for confirmation
const optimisticIsConfirmed = ref(props.isConfirmed);

// Watch for prop changes to sync optimistic state
watch(() => props.isConfirmed, (val) => {
    optimisticIsConfirmed.value = val;
}, { immediate: true });


const openPreview = () => {
    showPreview.value = true;
};

// Use Wayfinder actions
const pdfUrl = computed(() => props.offerId ? pdfRoute.url(props.offerId) : '');

const confirmOffer = async () => {
    if (!props.offerId) return;

    isConfirming.value = true;
    try {
        await apiClient.post(confirm(props.offerId).url, {}, { baseURL: '' });
        optimisticIsConfirmed.value = true;
        showPreview.value = false;
        toast.success(
            t('offers.toasts.offerConfirmed'),
            {
                description: t('offers.toasts.offerConfirmedDescription'),
            }
        );
        emit('confirmed');
    } catch (e: any) {
        console.error('Failed to confirm offer', e);
        const errorMessage = e.response?.data?.message || t('offers.toasts.confirmFailedDescription');
        toast.error(
            t('offers.toasts.confirmFailed'),
            {
                description: errorMessage,
            }
        );
    } finally {
        isConfirming.value = false;
    }
};

const handleDownload = async () => {
    if (!pdfUrl.value || isDownloading.value) return;

    isDownloading.value = true;

    // Show download started toast
    toast.info(
        t('offers.toasts.downloadStarted'),
        {
            description: t('offers.toasts.downloadStartedDescription'),
        }
    );

    try {
        const response = await apiClient.get(pdfUrl.value, {
            responseType: 'blob',
            baseURL: ''
        });
        const blob = new Blob([response.data], { type: 'application/pdf' });
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;

        // Try to get offer number from existingOffer in page props
        const offerNo = (page.props.existingOffer as any)?.offer_no || 'Draft';
        link.setAttribute('download', `Offer-${offerNo}.pdf`);

        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);

        toast.success(
            t('offers.toasts.downloadComplete'),
            {
                description: t('offers.toasts.downloadCompleteDescription'),
            }
        );
    } catch (e: any) {
        console.error('Download failed', e);
        const errorMessage = e.response?.data?.message || t('offers.toasts.downloadFailedDescription');
        toast.error(
            t('offers.toasts.downloadFailed'),
            {
                description: errorMessage,
            }
        );
    } finally {
        isDownloading.value = false;
    }
};

const unconfirmOffer = async () => {
    if (!props.offerId) return;

    isUnconfirming.value = true;
    try {
        await apiClient.post(unconfirm(props.offerId).url, {}, { baseURL: '' });
        optimisticIsConfirmed.value = false;
        toast.success(
            t('offers.toasts.offerUnconfirmed'),
            {
                description: t('offers.toasts.offerUnconfirmedDescription'),
            }
        );
        emit('confirmed'); // Trigger data refresh
    } catch (e: any) {
        console.error('Failed to unconfirm offer', e);
        const errorMessage = e.response?.data?.message || t('offers.toasts.unconfirmFailedDescription');
        toast.error(
            t('offers.toasts.unconfirmFailed'),
            {
                description: errorMessage,
            }
        );
    } finally {
        isUnconfirming.value = false;
    }
};


</script>

<template>
    <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700 min-w-0">
        <!-- Offer Details Header Cards -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Customer Card (Detailed) -->
            <div v-if="customer"
                class="xl:col-span-3 group relative p-5 md:p-7 rounded-3xl bg-zinc-100/50 dark:bg-zinc-900/50 backdrop-blur-2xl border border-zinc-200 dark:border-white/5 hover:border-primary/20 transition-all duration-500 shadow-2xl overflow-hidden min-w-0">
                <div class="absolute -right-12 -top-12 h-40 w-40 bg-primary/5 blur-3xl rounded-full" />

                <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 min-w-0">
                    <div class="space-y-5">
                        <div class="flex items-center gap-4">
                            <div
                                class="h-10 w-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary shadow-lg shadow-primary/5">
                                <Building class="h-5 w-5" />
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-0.5">{{
                                    t('offers.customer') }}</h4>
                                <p class="text-sm font-bold text-zinc-900 dark:text-white/90 leading-tight break-words min-w-0">
                                    {{ customer.company || customer.name || customer.full_name || customer.display_name
                                        || '—' }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3 pt-4 border-t border-zinc-200 dark:border-white/5">
                            <div class="flex flex-col gap-1">
                                <span class="text-[9px] font-black uppercase tracking-widest text-zinc-600">{{
                                    t('auth.email') }}</span>
                                <span class="text-xs font-semibold text-zinc-400 break-all">{{ customer.email || '—' }}</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-[9px] font-black uppercase tracking-widest text-zinc-600">{{
                                    t('customers.sections.contactInfo.phone') }}</span>
                                <span class="text-xs font-semibold text-zinc-400 break-all">{{ customer.phone || '—' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="flex items-center gap-3">
                            <MapPin class="h-4 w-4 text-zinc-600" />
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">{{
                                t('customers.sections.address.title') }}</h4>
                        </div>

                        <div
                            class="space-y-2 p-4 rounded-2xl bg-zinc-500/5 dark:bg-white/[0.02] border border-zinc-200 dark:border-white/5 min-h-[80px] flex flex-col justify-center">
                            <p class="text-xs font-bold text-zinc-600 dark:text-zinc-300">{{ customer.street || '—' }}
                            </p>
                            <p class="text-xs font-bold text-zinc-300">
                                {{ customer.postal_code || '' }} {{ customer.city || '' }}
                                <span v-if="!customer.postal_code && !customer.city">—</span>
                            </p>
                            <div class="pt-2 flex items-center gap-2">
                                <span
                                    class="px-2 py-0.5 rounded bg-zinc-200 dark:bg-zinc-800 text-[9px] font-black text-zinc-600 dark:text-zinc-400 uppercase tracking-widest">
                                    {{ getCountryName(customer.address_country_id || customer.country_id) || '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Payment Terms Card -->
            <div v-if="customer"
                class="xl:col-span-1 min-w-0 group relative p-7 rounded-3xl bg-zinc-100/50 dark:bg-zinc-900/50 backdrop-blur-2xl border border-zinc-200 dark:border-white/5 hover:border-amber-500/20 transition-all duration-500 shadow-2xl overflow-hidden">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-amber-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity" />
                <div class="relative space-y-6">
                    <div class="flex items-center gap-4">
                        <div
                            class="h-10 w-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-500 shadow-lg shadow-amber-500/5">
                            <CreditCard class="h-5 w-5" />
                        </div>
                        <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">{{ t('offers.labels.paymentTerms') }}</h4>
                    </div>

                    <!-- Terms Package Name (if exists) -->
                    <div v-if="termsPackageId || customer?.terms_package_id"
                        class="p-3 rounded-xl bg-amber-500/5 border border-amber-500/10">
                        <div class="flex items-center gap-2">
                            <span
                                class="text-[9px] font-black uppercase tracking widest text-amber-600 dark:text-amber-500/70">{{ t('offers.labels.package') }}</span>
                            <span class="text-xs font-bold text-amber-600 dark:text-amber-400">{{
                                getTermsPackageName(termsPackageId || customer?.terms_package_id) || '—' }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between group/term">
                            <span
                                class="text-[9px] font-black uppercase tracking-widest text-zinc-600 group-hover/term:text-zinc-500 transition-colors">{{
                                    t('customers.sections.businessInfo.paymentTerms') }}</span>
                            <span class="text-[11px] font-bold text-zinc-600 dark:text-zinc-300">{{
                                getPaymentTermName(paymentTermTypeId || customer?.payment_term_type_id) || '—' }}</span>
                        </div>
                        <div class="h-px bg-zinc-200 dark:bg-white/5 w-full"></div>
                        <div class="flex items-center justify-between group/term">
                            <span
                                class="text-[9px] font-black uppercase tracking-widest text-zinc-600 group-hover/term:text-zinc-500 transition-colors">{{
                                    t('customers.sections.businessInfo.deliveryTerms') }}</span>
                            <span class="text-[11px] font-bold text-zinc-600 dark:text-zinc-300">{{
                                getDeliveryTermName(deliveryTermTypeId || customer?.delivery_term_type_id) || '—'
                                }}</span>
                        </div>
                        <div class="h-px bg-zinc-200 dark:bg-white/5 w-full"></div>
                        <div class="flex items-center justify-between group/term">
                            <span
                                class="text-[9px] font-black uppercase tracking-widest text-zinc-600 group-hover/term:text-zinc-500 transition-colors">{{
                                    t('customers.sections.businessInfo.shippingMethod') }}</span>
                            <span class="text-[11px] font-bold text-zinc-600 dark:text-zinc-300">{{
                                getShippingMethodName(shippingMethodTypeId || customer?.shipping_method_type_id) || '—'
                                }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Title Card (with System & Category) -->
            <div v-if="title"
                class="xl:col-span-2 min-w-0 group relative p-5 md:p-7 rounded-3xl bg-zinc-100/50 dark:bg-zinc-900/50 backdrop-blur-2xl border border-zinc-200 dark:border-white/5 hover:border-primary/20 transition-all duration-500 shadow-2xl overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-primary/5 via-transparent to-transparent" />
                <div class="relative space-y-5">
                    <div class="flex items-center gap-6">
                        <div
                            class="h-10 w-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-zinc-400">
                            <FileText class="h-5 w-5" />
                        </div>
                        <div class="flex-1">
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">{{ t('offers.labels.title') }}</h4>
                            <p class="text-lg font-black text-zinc-900 dark:text-white tracking-tight break-words min-w-0">{{ title }}</p>
                        </div>
                    </div>

                    <!-- System & Category Info -->
                    <div v-if="system" class="pt-4 border-t border-zinc-200 dark:border-white/5 space-y-3">
                        <div class="flex items-center gap-3">
                            <Package class="h-4 w-4 text-zinc-600" />
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">{{
                                t('offers.systemAndCategory') }}</h4>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 min-w-0">
                            <div class="flex flex-col gap-1">
                                <span
                                    class="text-[9px] font-black uppercase tracking-widest text-zinc-600">{{ t('offers.labels.system') }}</span>
                                <span class="text-xs font-semibold text-zinc-300">{{ localize(system.name) }}</span>
                            </div>
                            <div v-if="generalCategory" class="flex flex-col gap-1">
                                <span class="text-[9px] font-black uppercase tracking-widest text-zinc-600">{{
                                    t('catalog.categories') }}</span>
                                <span class="text-xs font-semibold text-zinc-600 dark:text-zinc-300">{{
                                    localize(generalCategory.name)
                                }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes Card -->
            <div v-if="(page.props.existingOffer as any)?.notes"
                class="xl:col-span-3 min-w-0 group relative p-5 md:p-7 rounded-3xl bg-zinc-100/50 dark:bg-zinc-900/50 backdrop-blur-2xl border border-zinc-200 dark:border-white/5 hover:border-blue-500/20 transition-all duration-500 shadow-2xl overflow-hidden">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity" />
                <div class="relative space-y-6">
                    <div class="flex items-center gap-4">
                        <div
                            class="h-10 w-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-500 shadow-lg shadow-blue-500/5">
                            <FileText class="h-5 w-5" />
                        </div>
                        <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">
                            {{ t('offers.notes') }}
                        </h4>
                    </div>

                    <div class="max-w-4xl">
                        <p
                            class="text-xs font-medium text-zinc-600 dark:text-zinc-400 leading-relaxed whitespace-pre-line bg-zinc-500/5 dark:bg-white/[0.02] p-4 rounded-2xl border border-zinc-200 dark:border-white/5">
                            {{ (page.props.existingOffer as any).notes }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table Container -->
        <OfferItemsTable 
            :items="itemsArray"
            :customer-discount-percent="customerDiscountPercent"
            :global-discount-percent="props.globalDiscount"
            :currency-symbol="currencySymbol"
            :is-read-only="true"
        />

        <!-- Pricing Summary Container -->
        <div
            class="p-8 rounded-3xl bg-zinc-100/50 dark:bg-zinc-900/50 backdrop-blur-2xl border border-zinc-200 dark:border-white/5 shadow-2xl">
            <OfferPricingSummary :items-count="itemsArray.length" :offer-totals="offerTotals"
                :customer-discount-percent="customerDiscountPercent" :currency-code="currencyCode"
                :currency-symbol="currencySymbol" :read-only="true" :initial-global-discount="props.globalDiscount" />
        </div>

        <!-- Action Buttons Footer -->
        <div class="flex items-center justify-between pt-10 border-t border-white/5">
            <Button variant="ghost" @click="emit('back')"
                class="h-12 px-8 rounded-2xl text-xs font-black uppercase tracking-[0.2em] text-zinc-500 hover:text-white transition-all">
                <ChevronLeft class="mr-2 h-4 w-4" />
                {{ t('common.buttons.back') }}
            </Button>

            <div class="flex items-center gap-4">
                <Button variant="outline" :disabled="!optimisticIsConfirmed"
                    :class="{ 'opacity-30 cursor-not-allowed': !optimisticIsConfirmed, 'hover:bg-zinc-100 dark:hover:bg-white/10': optimisticIsConfirmed }"
                    class="h-12 px-8 rounded-2xl border-white/5 bg-white/5 text-xs font-black uppercase tracking-widest transition-all">
                    <Send class="mr-2 h-4 w-4" />
                    {{ t('offers.sendOffer') }}
                </Button>
                <Button variant="outline" :disabled="!optimisticIsConfirmed || isDownloading" @click="handleDownload"
                    :class="{ 'opacity-30 cursor-not-allowed': !optimisticIsConfirmed, 'hover:bg-zinc-100 dark:hover:bg-white/10': optimisticIsConfirmed && !isDownloading }"
                    class="h-12 px-8 rounded-2xl border-white/5 bg-white/5 text-xs font-black uppercase tracking-widest transition-all">
                    <Loader2 v-if="isDownloading" class="mr-2 h-4 w-4 animate-spin" />
                    <Download v-else class="mr-2 h-4 w-4" />
                    {{ isDownloading ? t('offers.messages.downloading') : t('offers.downloadPdf') }}
                </Button>

                <Button v-if="!optimisticIsConfirmed" @click="openPreview"
                    class="h-12 px-10 rounded-2xl bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-zinc-200 shadow-[0_10px_20px_-10px_rgba(0,0,0,0.3)] dark:shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 scale-100 hover:scale-105 active:scale-95">
                    <CheckCircle class="mr-2 h-4 w-4" />
                    <span class="text-xs font-black uppercase tracking-widest">{{ t('offers.confirmOffer') }}</span>
                </Button>
                <div v-else class="flex items-center gap-3">
                    <Button disabled
                        class="h-12 px-10 rounded-2xl bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 cursor-default opacity-100">
                        <CheckCircle class="mr-2 h-4 w-4" />
                        <span class="text-xs font-black uppercase tracking-widest">{{ t('common.confirmed') }}</span>
                    </Button>
                    <Button @click="unconfirmOffer" :disabled="isUnconfirming" variant="outline"
                        class="h-12 px-6 rounded-2xl border-amber-500/20 bg-amber-500/5 text-amber-600 hover:bg-amber-500/10 hover:border-amber-500/30 transition-all">
                        <Loader2 v-if="isUnconfirming" class="mr-2 h-4 w-4 animate-spin" />
                        <span class="text-xs font-black uppercase tracking-widest">
                            {{ isUnconfirming ? t('offers.buttons.unconfirming') : t('common.buttons.unconfirm') }}
                        </span>
                    </Button>
                </div>
            </div>
        </div>
    </div>

    <Dialog :open="showPreview" @update:open="showPreview = $event">
        <DialogContent
            class="sm:max-w-[1400px] w-[95vw] h-[92vh] flex flex-col p-0 gap-0 overflow-hidden bg-zinc-100 dark:bg-zinc-900 border-zinc-200 dark:border-white/10 sm:rounded-3xl">
            <DialogHeader
                class="px-6 py-4 border-b border-zinc-200 dark:border-white/5 bg-white dark:bg-zinc-900/50 backdrop-blur-xl z-10 shrink-0">
                <div class="flex items-center justify-between">
                    <div>
                        <DialogTitle class="text-lg font-bold">{{ t('offers.preview.title') }}</DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground">{{ t('offers.preview.description') }}</DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <div class="flex-1 bg-zinc-200/50 dark:bg-black/20 p-4 overflow-hidden relative">
                <iframe v-if="pdfUrl" :src="pdfUrl"
                    class="w-full h-full rounded-xl border border-zinc-200 dark:border-white/5 shadow-inner bg-white"
                    frameborder="0"></iframe>
            </div>

            <DialogFooter
                class="px-6 py-4 border-t border-zinc-200 dark:border-white/5 bg-white dark:bg-zinc-900/50 backdrop-blur-xl shrink-0 gap-3">
                <Button variant="ghost" @click="showPreview = false">{{ t('common.buttons.cancel') }}</Button>
                <Button @click="confirmOffer" :disabled="isConfirming"
                    class="bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-zinc-200">
                    <span v-if="isConfirming"
                        class="mr-2 h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent"></span>
                    {{ isConfirming ? t('offers.buttons.confirming') : t('offers.preview.buttons.confirmAndEnable') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
