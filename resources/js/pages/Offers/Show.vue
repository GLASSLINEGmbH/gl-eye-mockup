<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="`${offer.offer_no || t('offers.labels.untitled')} - ${t('common.details')}`" />

        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
            <!-- Glass Header Banner -->
            <div
                class="relative overflow-hidden rounded-3xl border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm p-6 lg:p-8"
            >
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
                    <div class="flex items-center gap-5">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-500/10 border border-blue-500/20 shadow-inner group"
                        >
                            <FileText class="h-8 w-8 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform" />
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-1.5">
                                <h1 class="text-3xl font-black tracking-tighter text-zinc-900 dark:text-white">
                                    {{ offer.offer_no || t('offers.labels.untitled') }}
                                </h1>
                                <Badge
                                    :variant="getStatusVariant(offer.status)"
                                    class="px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em]"
                                >
                                    {{ t(`offers.statuses.${offer.status}`) }}
                                </Badge>
                                <Badge
                                    v-if="offer.is_confirmed"
                                    variant="outline"
                                    class="px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] border-green-500/50 text-green-600 dark:text-green-400 bg-green-500/5"
                                >
                                    {{ t('offers.labels.pdfConfirmed') }}
                                </Badge>
                            </div>
                            <div class="flex items-center gap-3 text-xs font-bold text-zinc-500 uppercase tracking-widest">
                                <span class="text-zinc-900 dark:text-white">{{ offer.title }}</span>
                                <span class="text-zinc-300 dark:text-zinc-800">/</span>
                                <span>{{ formatDate(offer.created_at) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- PDF Download -->
                        <Button
                            variant="outline"
                            @click="downloadPdf"
                            class="rounded-2xl border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all font-bold px-5"
                        >
                            <Download class="mr-2 h-4 w-4" />
                            {{ t('offers.downloadPdf') }}
                        </Button>

                        <!-- Send Offer -->
                        <OfferSendDialog
                            :offer="offer"
                            :customer="offer.customer"
                            :partners="offer.customer?.contact_persons || []"
                        />

                        <!-- Edit Offer -->
                        <Button
                            v-if="offer.is_editable"
                            variant="outline"
                            @click="handleEdit"
                            class="rounded-2xl border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-zinc-800 font-bold px-5"
                        >
                            <Pencil class="mr-2 h-4 w-4" />
                            {{ t('common.edit') }}
                        </Button>

                        <!-- Confirm/Unconfirm -->
                        <template v-if="offer.is_editable">
                            <Button
                                v-if="!offer.is_confirmed"
                                variant="default"
                                @click="handleConfirm"
                                :disabled="confirmLoading"
                                class="rounded-2xl shadow-lg shadow-blue-500/20 bg-blue-600 hover:bg-blue-700 text-white font-bold px-6"
                            >
                                <Loader2 v-if="confirmLoading" class="mr-2 h-4 w-4 animate-spin" />
                                <CheckCircle2 v-else class="mr-2 h-4 w-4" />
                                {{ t('offers.confirmOffer') }}
                            </Button>
                            <Button
                                v-else
                                variant="destructive"
                                @click="handleUnconfirm"
                                :disabled="confirmLoading"
                                class="rounded-2xl font-bold px-6"
                            >
                                <Loader2 v-if="confirmLoading" class="mr-2 h-4 w-4 animate-spin" />
                                <XCircle v-else class="mr-2 h-4 w-4" />
                                {{ t('common.buttons.unconfirm') }}
                            </Button>
                        </template>
                    </div>
                </div>

                <!-- Decorative corner glow -->
                <div
                    class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-blue-500/5 blur-3xl pointer-events-none"
                />
            </div>

            <!-- High-Level Financial Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <Card
                    v-for="stat in summaryStats"
                    :key="stat.label"
                    class="group relative overflow-hidden transition-all duration-500 hover:scale-[1.02] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:shadow-2xl hover:shadow-blue-500/10 rounded-3xl"
                >
                    <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                        <div class="absolute -top-12 -right-12 h-32 w-32 rounded-full bg-blue-500/5 blur-3xl transition-all duration-700 opacity-0 group-hover:opacity-100 group-hover:scale-150" />
                    </div>
                    
                    <CardContent class="p-7 relative transition-all duration-300">
                        <p class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 group-hover:text-blue-500 transition-colors mb-3">
                            {{ stat.label }}
                        </p>
                        <div class="flex items-baseline gap-2">
                             <h3 class="text-3xl font-black tracking-tighter text-zinc-900 dark:text-white leading-none">
                                {{ stat.value }}
                            </h3>
                        </div>
                        <p v-if="stat.subtext" class="text-[11px] font-bold text-zinc-400 mt-3 uppercase tracking-widest flex items-center gap-2">
                            <span class="h-1 w-1 rounded-full bg-zinc-300 dark:bg-zinc-700" />
                            {{ stat.subtext }}
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Sales Stage Stepper -->
            <OfferSalesStepper
                :offer-id="offer.id"
                :sales-stage="offer.sales_stage ?? null"
                :is-editable="offer.is_editable"
            />

            <!-- Split Panel: PDF Viewer | Details -->
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                <!-- Left: PDF Viewer (Sticky) -->
                <div class="w-full lg:w-[55%] lg:sticky lg:top-24">
                    <Card
                        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl h-[600px] lg:h-[calc(100vh-14rem)] relative flex flex-col"
                    >
                        <div
                            v-if="pdfLoading"
                            class="absolute inset-0 flex flex-col items-center justify-center bg-zinc-100/10 dark:bg-zinc-900/10 z-20"
                        >
                            <div class="relative">
                                <div class="h-16 w-16 rounded-full border-4 border-blue-500/20 animate-pulse" />
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <Loader2 class="h-8 w-8 animate-spin text-blue-500" />
                                </div>
                            </div>
                            <p class="mt-4 text-xs font-black uppercase tracking-widest text-zinc-500 animate-pulse">
                                {{ t('offers.messages.downloading') }}
                            </p>
                        </div>

                        <iframe
                            :src="`${pdfShow(offer.id).url}#toolbar=0`"
                            class="w-full h-full border-0 rounded-3xl"
                            @load="pdfLoading = false"
                        />
                    </Card>
                </div>

                <!-- Right: Scrollable Details -->
                <div class="w-full lg:w-[45%] flex flex-col gap-6 lg:pb-12">

                    <!-- Client Engagement -->
                    <OfferEngagementCard
                        :view-count="offer.view_count"
                        :viewed-at="offer.viewed_at"
                    />

                    <!-- Confirmation Status Indicator -->
                    <Card
                        :class="[
                            'rounded-3xl border transition-colors overflow-hidden relative',
                            offer.is_confirmed
                                ? 'border-green-500/30 bg-green-500/5 dark:bg-green-500/10'
                                : 'border-amber-500/30 bg-amber-500/5 dark:bg-amber-500/10'
                        ]"
                    >
                        <div
                            :class="[
                                'absolute left-0 top-0 bottom-0 w-1.5',
                                offer.is_confirmed ? 'bg-green-500' : 'bg-amber-500'
                            ]"
                        />
                        <CardContent class="p-6">
                            <div class="flex items-center gap-4">
                                <div
                                    :class="[
                                        'flex h-12 w-12 items-center justify-center rounded-2xl transition-all duration-500',
                                        offer.is_confirmed
                                            ? 'bg-green-500/20 text-green-600 dark:text-green-400'
                                            : 'bg-amber-500/20 text-amber-600 dark:text-amber-400'
                                    ]"
                                >
                                    <CheckCircle2 v-if="offer.is_confirmed" class="h-6 w-6" />
                                    <Clock v-else class="h-6 w-6" />
                                </div>
                                <div>
                                    <h3
                                        :class="[
                                            'text-sm font-black uppercase tracking-widest',
                                            offer.is_confirmed ? 'text-green-700 dark:text-green-400' : 'text-amber-700 dark:text-amber-400'
                                        ]"
                                    >
                                        {{ offer.is_confirmed ? t('offers.statuses.confirmed') : t('offers.statuses.pendingConfirmation') }}
                                    </h3>
                                    <p
                                        class="text-xs font-bold mt-0.5"
                                        :class="offer.is_confirmed ? 'text-green-600/70 dark:text-green-500/60' : 'text-amber-600/70 dark:text-amber-500/60'"
                                    >
                                        <template v-if="offer.is_confirmed">
                                            {{ formatDate(offer.pdf_preview_confirmed_at!) }}
                                            <span v-if="offer.confirmed_by_name" class="ml-1 opacity-60">
                                                / {{ offer.confirmed_by_name }}
                                            </span>
                                        </template>
                                        <template v-else>
                                            {{ t('offers.messages.selectLogisticsPayment') }}
                                        </template>
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Customer Profile -->
                    <Card
                        class="border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl overflow-hidden"
                    >
                        <CardHeader class="pb-3 px-6 pt-6">
                            <CardTitle class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                                <User class="h-3 w-3" />
                                {{ t('offers.labels.customer') }}
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="px-6 pb-6 space-y-5">
                            <div v-if="offer.customer" class="flex items-center gap-4">
                                <Avatar class="h-14 w-14 rounded-2xl border-2 border-white/10 shadow-lg">
                                    <AvatarFallback class="bg-gradient-to-br from-blue-600 to-blue-800 text-white font-black text-lg">
                                        {{ getInitials(offer.customer.display_name) }}
                                    </AvatarFallback>
                                </Avatar>
                                <div class="min-w-0">
                                    <p class="text-base font-black tracking-tight text-zinc-900 dark:text-white truncate">
                                        {{ offer.customer.display_name }}
                                    </p>
                                    <p class="text-xs font-bold text-zinc-400 truncate">
                                        {{ offer.customer.email }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-zinc-500/5 border border-zinc-500/10">
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500">
                                        {{ t('common.labels.workspace') }}
                                    </p>
                                    <p class="text-xs font-bold text-zinc-900 dark:text-white">
                                        {{ offer.workspace?.name }}
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500">
                                        {{ t('offers.labels.currency') }}
                                    </p>
                                    <p class="text-xs font-bold text-zinc-900 dark:text-white">
                                        {{ offer.currency?.code }} ({{ offer.currency?.symbol }})
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Terms & Logistics -->
                    <Card
                        class="border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl overflow-hidden"
                    >
                        <CardHeader class="pb-3 px-6 pt-6 border-b border-zinc-200/50 dark:border-white/5">
                            <CardTitle class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                                <Package class="h-3 w-3" />
                                {{ t('offers.labels.paymentShipping') }}
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="p-0">
                            <div class="divide-y divide-zinc-200/50 dark:divide-white/5">
                                <div class="p-5 group hover:bg-zinc-500/5 transition-colors">
                                    <p class="text-[9px] font-black uppercase tracking-[0.15em] text-zinc-400 mb-1 group-hover:text-blue-500 transition-colors">
                                        {{ t('offers.labels.paymentTerms') }}
                                    </p>
                                    <p class="text-xs font-bold text-zinc-900 dark:text-white">{{ offer.payment_term_name || '—' }}</p>
                                </div>
                                <div class="p-5 group hover:bg-zinc-500/5 transition-colors">
                                    <p class="text-[9px] font-black uppercase tracking-[0.15em] text-zinc-400 mb-1 group-hover:text-blue-500 transition-colors">
                                        {{ t('offers.labels.shippingMethod') }}
                                    </p>
                                    <p class="text-xs font-bold text-zinc-900 dark:text-white">{{ offer.shipping_method_name || '—' }}</p>
                                </div>
                                <div v-if="offer.delivery_term_name" class="p-5 bg-blue-500/5 group hover:bg-blue-500/10 transition-colors">
                                    <div class="flex justify-between items-center">
                                        <p class="text-[9px] font-black uppercase tracking-[0.15em] text-blue-500 mb-1">
                                            {{ t('offers.labels.delivery') }}
                                        </p>
                                        <div class="px-2 py-0.5 rounded-md bg-blue-500/10 text-[10px] font-black text-blue-600 dark:text-blue-400">
                                            ACTIVE
                                        </div>
                                    </div>
                                    <p class="text-xs font-bold text-zinc-900 dark:text-white">{{ offer.delivery_term_name }}</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Footnotes -->
                    <Card
                        v-if="offer.notes"
                        class="border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl rounded-3xl overflow-hidden"
                    >
                        <CardHeader class="pb-3 px-6 pt-6 border-b border-zinc-200/50 dark:border-white/5">
                            <CardTitle class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                                <AlignLeft class="h-3 w-3" />
                                {{ t('offers.labels.notes') }}
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="p-6">
                            <div class="relative">
                                <div class="absolute -left-3 top-0 bottom-0 w-1 rounded-full bg-zinc-200 dark:bg-zinc-800" />
                                <p class="text-xs font-medium leading-relaxed text-zinc-600 dark:text-zinc-400 italic">
                                    "{{ offer.notes }}"
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { toast } from 'vue-sonner';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Avatar, AvatarFallback } from '@/shared/components/ui/avatar';
import {
    FileText,
    Pencil,
    Download,
    CheckCircle2,
    XCircle,
    User,
    Package,
    Loader2,
    Target,
    Clock,
    Eye,
    AlignLeft
} from 'lucide-vue-next';
import {
    index as offersIndex,
    edit as offerEdit,
} from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import { show as pdfShow } from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferPdfController';
import { formatDate, formatCurrency } from '@/shared/lib/formatters';
import { OfferSalesStepper, OfferEngagementCard, OfferSendDialog } from '@/Offers/Components';

const { t } = useI18n();

interface Offer {
    id: number;
    offer_no: string;
    title: string | null;
    status: string;
    sales_stage?: string | null;
    sales_stage_label?: string | null;
    sales_stage_percentage?: number | null;
    total: number;
    subtotal: number;
    vat: number;
    vat_rate: number;
    global_discount: number;
    created_at: string;
    valid_until: string | null;
    is_editable: boolean;
    is_confirmed: boolean;
    pdf_preview_confirmed_at: string | null;
    confirmed_by_name?: string | null;
    view_count: number;
    viewed_at: string | null;
    currency?: {
        symbol: string;
        code: string;
    };
    notes?: string | null;
    customer?: {
        display_name: string;
        email: string;
        notes?: string | null;
        contact_persons?: Array<any>;
    };
    workspace?: {
        name: string;
    };
    items?: Array<any>;
    payment_term_name?: string;
    delivery_term_name?: string;
    shipping_method_name?: string;
}

const props = defineProps<{
    offer: Offer;
}>();

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: t('offers.title'), href: offersIndex().url, title: t('offers.title') },
    { label: props.offer.offer_no || t('common.details'), href: '#', title: t('common.details') },
];

const pdfLoading = ref(true);
const confirmLoading = ref(false);

const summaryStats = computed(() => [
    {
        label: t('offers.labels.total'),
        value: formatCurrency(props.offer.total, props.offer.currency?.symbol),
        subtext: props.offer.currency?.code
    },
    {
        label: t('offers.labels.vat'),
        value: formatCurrency(props.offer.vat, props.offer.currency?.symbol),
        subtext: `${props.offer.vat_rate}% MWST`
    },
    {
        label: t('common.labels.items'),
        value: props.offer.items?.length || 0,
        subtext: 'POSITIONEN'
    },
    {
        label: t('offers.labels.validUntil'),
        value: props.offer.valid_until ? formatDate(props.offer.valid_until) : '—',
        subtext: props.offer.valid_until ? 'GÜLTIGKEIT' : 'KEIN DATUM'
    }
]);

const handleEdit = () => {
    router.visit(offerEdit(props.offer.id).url);
};

const handleConfirm = () => {
    confirmLoading.value = true;
    router.post(`/offers/${props.offer.id}/confirm`, {}, {
        preserveScroll: true,
        onSuccess: () => toast.success(t('offers.messages.confirmedSuccessfully')),
        onError: () => toast.error(t('offers.messages.errorConfirming')),
        onFinish: () => { confirmLoading.value = false; },
    });
};

const handleUnconfirm = () => {
    confirmLoading.value = true;
    router.post(`/offers/${props.offer.id}/unconfirm`, {}, {
        preserveScroll: true,
        onSuccess: () => toast.success(t('offers.messages.unconfirmedSuccessfully')),
        onError: () => toast.error(t('offers.messages.errorUnconfirming')),
        onFinish: () => { confirmLoading.value = false; },
    });
};

const downloadPdf = () => {
    window.open(pdfShow(props.offer.id).url, '_blank');
};

const getInitials = (name: string) => {
    return name?.split(' ').map(n => n[0]).join('').toUpperCase() || 'CU';
};

const getStatusVariant = (status: string): 'default' | 'secondary' | 'outline' => {
    const variants: Record<string, 'default' | 'secondary' | 'outline'> = {
        draft: 'secondary',
        sent: 'default',
    };
    return variants[status] || 'outline';
};
</script>
