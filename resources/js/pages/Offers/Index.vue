<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="t('offers.title')" />

        <div class="flex flex-1 flex-col gap-8 pb-12">

            <!-- ─── Header Section ────────────────────────────────────────── -->
            <header class="relative group rounded-3xl border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-2xl p-8 lg:p-10 shadow-2xl overflow-hidden">
                <!-- Background Glowing Elements -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl transition-transform duration-1000 group-hover:scale-110" />
                    <div class="absolute -bottom-32 -left-32 h-80 w-80 rounded-full bg-blue-500/5 blur-3xl transition-transform duration-1000 group-hover:scale-125 group-hover:bg-blue-500/10" />
                </div>

                <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-5">
                        <div class="flex items-center gap-6">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 shadow-xl shadow-blue-500/10 ring-1 ring-blue-500/20 transition-all duration-500 group-hover:scale-110 group-hover:rotate-3">
                                <FileText class="h-8 w-8" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2 text-[10px] font-black tracking-[0.3em] text-zinc-500 dark:text-zinc-400 uppercase mb-2">
                                    <span class="inline-block w-3 h-px bg-blue-500" />
                                    {{ t('offers.title') }}
                                </div>
                                <h1 class="text-4xl font-black tracking-tighter text-zinc-900 dark:text-white sm:text-5xl lg:text-6xl">
                                    {{ t('offers.overview') }}
                                </h1>
                            </div>
                        </div>
                        <p class="max-w-2xl text-lg font-medium text-zinc-500 dark:text-zinc-400 leading-relaxed">
                            {{ t('offers.description') }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <!-- Search Box -->
                        <div class="group/search relative">
                            <Input
                                v-model="localFilters.number"
                                :placeholder="t('offers.labels.offerNo')"
                                class="h-14 pl-14 pr-6 w-full sm:w-80 bg-white/50 dark:bg-zinc-950/40 border-zinc-200/50 dark:border-white/5 text-zinc-900 dark:text-white placeholder:text-zinc-400 dark:placeholder:text-zinc-600 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-sm shadow-sm rounded-2xl"
                                @input="handleSearch"
                            />
                            <Search class="absolute top-1/2 left-5 h-5 w-5 -translate-y-1/2 text-zinc-400 dark:text-zinc-600 transition-colors group-focus-within/search:text-blue-500" />
                        </div>

                        <!-- Create Action -->
                        <Button
                            class="h-14 px-8 gap-3 bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-zinc-200 shadow-2xl shadow-zinc-900/20 dark:shadow-white/10 transition-all hover:scale-[1.02] active:scale-[0.98] rounded-2xl font-black text-sm uppercase tracking-widest"
                            @click="createOffer"
                        >
                            <Plus class="h-5 w-5" />
                            {{ t('offers.buttons.createNew') }}
                        </Button>
                    </div>
                </div>
            </header>

            <!-- ─── KPI Dashboard Section ──────────────────────────────────── -->
            <OfferKpiStrip
                :total="summary.total"
                :draft="summary.draft"
                :sent="summary.sent"
                :avg-stage-percentage="summary.avg_stage_percentage"
            />

            <!-- ─── Filters & Controls ──────────────────────────────────────── -->
            <OfferFiltersBar
                :filters="{ status: localFilters.status, sales_stage: localFilters.sales_stage, sort: localFilters.sort }"
                :sales-stage-options="salesStageOptions"
                @change="onFiltersChange"
                @reset="onResetFilters"
            />

            <!-- ─── Offers Table Collection ────────────────────────────────── -->
            <div class="space-y-6">
                <Card class="bg-white/50 dark:bg-zinc-900/40 border-zinc-200/50 dark:border-white/5 backdrop-blur-2xl shadow-xl ring-1 ring-black/5 rounded-[2.5rem] overflow-hidden">
                    <CardContent class="p-0">

                        <!-- State: No Offers at all -->
                        <div
                            v-if="offers.meta.total === 0 && !hasActiveFilters"
                            class="flex flex-col items-center justify-center gap-6 py-32 text-center"
                        >
                            <div class="relative group">
                                <div class="absolute inset-0 bg-blue-500/20 blur-2xl rounded-full transition-transform group-hover:scale-150" />
                                <div class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-white/10 shadow-2xl">
                                    <FileText class="h-12 w-12 text-blue-500" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <p class="text-2xl font-black tracking-tight text-zinc-900 dark:text-white">{{ t('offers.messages.noOffersYet') }}</p>
                                <p class="text-zinc-500 font-medium max-w-sm mx-auto">{{ t('offers.messages.createFirstOffer') }}</p>
                            </div>
                            <Button
                                class="h-14 px-8 gap-3 bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-zinc-200 shadow-xl transition-all hover:scale-[1.05] rounded-2xl font-black uppercase tracking-widest text-xs"
                                @click="createOffer"
                            >
                                <Plus class="h-5 w-5" />
                                {{ t('offers.buttons.createNew') }}
                            </Button>
                        </div>

                        <!-- State: Filtered Empty Result -->
                        <div
                            v-else-if="offers.data.length === 0"
                            class="flex flex-col items-center justify-center gap-6 py-32 text-center"
                        >
                            <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-zinc-100 dark:bg-zinc-900/50 ring-1 ring-zinc-200 dark:ring-white/10 shadow-inner">
                                <SearchX class="h-10 w-10 text-zinc-400 dark:text-zinc-600" />
                            </div>
                            <div class="space-y-2">
                                <p class="text-2xl font-black tracking-tight text-zinc-900 dark:text-white">{{ t('offers.messages.noOffersFound') }}</p>
                                <p class="text-zinc-500 font-medium">{{ t('offers.messages.tryDifferentFilters') }}</p>
                            </div>
                            <Button 
                                variant="outline" 
                                class="h-12 px-6 gap-2 rounded-2xl font-bold bg-white dark:bg-zinc-900 border-zinc-200 dark:border-white/10 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all" 
                                @click="onResetFilters"
                            >
                                <X class="h-4 w-4" />
                                {{ t('offers.resetFilters') }}
                            </Button>
                        </div>

                        <!-- Data Table Rendering -->
                        <div v-else class="overflow-x-auto">
                            <Table>
                                <TableHeader>
                                    <TableRow class="bg-zinc-50/50 dark:bg-zinc-950/40 border-b border-zinc-200/50 dark:border-white/5 hover:bg-zinc-50/50 dark:hover:bg-zinc-950/40">
                                        <TableHead class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('offers.labels.offerNo') }}
                                        </TableHead>
                                        <TableHead class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('offers.labels.customer') }}
                                        </TableHead>
                                        <TableHead class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8 min-w-[300px]">
                                            {{ t('offers.labels.salesStage') }}
                                        </TableHead>
                                        <TableHead class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('offers.labels.status') }}
                                        </TableHead>
                                        <TableHead class="text-right text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('offers.labels.total') }}
                                        </TableHead>
                                        <TableHead class="text-center text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8 whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-2">
                                                <Eye class="h-3.5 w-3.5" />
                                                {{ t('offers.labels.views') }}
                                            </div>
                                        </TableHead>
                                        <TableHead class="text-center text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('offers.labels.pdfConfirmed') }}
                                        </TableHead>
                                        <TableHead class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('offers.labels.createdAt') }}
                                        </TableHead>
                                        <TableHead class="text-right text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-500 py-6 px-8">
                                            {{ t('common.labels.actions') }}
                                        </TableHead>
                                    </TableRow>
                                </TableHeader>

                                <TableBody>
                                    <TableRow
                                        v-for="offer in offers.data"
                                        :key="offer.id"
                                        class="group cursor-pointer transition-all duration-300 hover:bg-blue-500/[0.03] dark:hover:bg-blue-500/[0.05] border-b border-zinc-100 dark:border-white/5 active:bg-zinc-50 dark:active:bg-zinc-950/50"
                                        @click="viewOffer(offer.id)"
                                    >
                                        <!-- Offer ID Monospace -->
                                        <TableCell class="py-5 px-8">
                                            <span class="font-mono text-xs font-black text-zinc-500 dark:text-zinc-400 bg-zinc-100 dark:bg-zinc-800 px-2 py-1 rounded-md">{{ offer.offer_no }}</span>
                                        </TableCell>

                                        <!-- Customer Information -->
                                        <TableCell class="py-5 px-8">
                                            <div class="space-y-1">
                                                <p class="text-sm font-black text-zinc-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors truncate max-w-[240px]">
                                                    {{ offer.customer?.display_name ?? '—' }}
                                                </p>
                                                <p v-if="offer.title" class="text-[11px] text-zinc-400 font-bold uppercase tracking-wider truncate max-w-[240px]">
                                                    {{ offer.title }}
                                                </p>
                                            </div>
                                        </TableCell>

                                        <!-- Interactive Sales Maturity -->
                                        <TableCell class="py-5 px-8" @click.stop>
                                            <OfferStageDots
                                                :sales-stage="offer.sales_stage"
                                                :sales-stage-percentage="offer.sales_stage_percentage ?? null"
                                                :sales-stage-sort-order="offer.sales_stage_sort_order ?? null"
                                                :sales-stage-label="offer.sales_stage_label ?? null"
                                                :sales-stage-color="offer.sales_stage_color ?? null"
                                            />
                                        </TableCell>

                                        <!-- Status Pill -->
                                        <TableCell class="py-5 px-8">
                                            <Badge
                                                variant="outline"
                                                class="text-[10px] font-black uppercase tracking-wider rounded-lg px-3 py-1.5 border-zinc-200/50 dark:border-white/10 bg-white dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 shadow-sm"
                                                :class="{
                                                    'border-blue-500/30 dark:border-blue-500/30 bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 ring-4 ring-blue-500/[0.03]': offer.status === 'sent',
                                                }"
                                            >
                                                {{ t(`offers.statuses.${offer.status}`) }}
                                            </Badge>
                                        </TableCell>

                                        <!-- Financials -->
                                        <TableCell class="py-5 px-8 text-right">
                                            <span class="text-sm font-black text-zinc-900 dark:text-white tabular-nums whitespace-nowrap">
                                                {{ formatCurrency(offer.total, offer.currency?.symbol) }}
                                            </span>
                                        </TableCell>

                                        <!-- Analytics (Views) -->
                                        <TableCell class="py-5 px-8 text-center">
                                            <div v-if="offer.view_count > 0" class="flex flex-col items-center gap-0.5">
                                                <span class="text-xs font-black text-zinc-900 dark:text-white">{{ offer.view_count }}</span>
                                                <span class="text-[8px] font-black uppercase tracking-tighter text-zinc-400">{{ t('offers.labels.views') }}</span>
                                            </div>
                                            <span v-else class="text-zinc-300 dark:text-zinc-800 text-xs">—</span>
                                        </TableCell>

                                        <!-- Compliance check -->
                                        <TableCell class="py-5 px-8 text-center">
                                            <div class="relative flex items-center justify-center">
                                                <div v-if="offer.is_confirmed" class="relative">
                                                    <div class="absolute inset-0 bg-emerald-500/30 blur-md rounded-full scale-150 animate-pulse" />
                                                    <CheckCircle class="relative h-5 w-5 text-emerald-500" />
                                                </div>
                                                <span v-else class="text-zinc-300 dark:text-zinc-800 text-xs">—</span>
                                            </div>
                                        </TableCell>

                                        <!-- Temporal data -->
                                        <TableCell class="py-5 px-8">
                                            <div class="flex flex-col">
                                                <span class="text-[11px] font-bold text-zinc-900 dark:text-zinc-300 whitespace-nowrap uppercase tracking-wider">
                                                    {{ formatRelative(offer.created_at) }}
                                                </span>
                                                <span class="text-[9px] font-medium text-zinc-400 uppercase tracking-tighter tabular-nums">
                                                    {{ new Date(offer.created_at).toLocaleDateString(undefined, { month: 'short', day: '2-digit', year: 'numeric' }) }}
                                                </span>
                                            </div>
                                        </TableCell>

                                        <!-- Inline Context Actions -->
                                        <TableCell class="py-5 px-8 text-right" @click.stop>
                                            <OfferActionsMenu
                                                :offer-id="offer.id"
                                                :is-editable="offer.is_editable"
                                                :is-confirmed="offer.is_confirmed"
                                                @delete="onDeleteOffer"
                                            />
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </div>
                    </CardContent>
                </Card>

                <!-- ─── Elegant Pagination ──────────────────────────────────── -->
                <div 
                    v-if="offers.meta.last_page > 1" 
                    class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between px-4"
                >
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-white/5 text-zinc-400 dark:text-zinc-600 ring-1 ring-zinc-200 dark:ring-white/10 shadow-inner">
                            <FileText class="h-5 w-5" />
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">
                                {{ t('common.pagination.showing') }}
                            </p>
                            <p class="text-sm font-black text-zinc-900 dark:text-white">
                                {{ offers.meta.from }}–{{ offers.meta.to }} <span class="text-zinc-400 font-medium lowercase">{{ t('common.of') }}</span> {{ offers.meta.total }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <Button
                            variant="ghost"
                            size="icon"
                            class="h-10 w-10 text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-white/5 rounded-xl transition-all"
                            :disabled="offers.meta.current_page === 1"
                            @click="onPageChange(offers.meta.current_page - 1)"
                        >
                            <ChevronLeft class="h-5 w-5" />
                        </Button>
                        
                        <div class="flex items-center gap-1">
                            <div 
                                v-for="page in offers.meta.last_page" 
                                :key="page"
                                @click="onPageChange(page)"
                                :class="[
                                    'h-10 min-w-10 flex items-center justify-center rounded-xl cursor-pointer transition-all font-black text-xs',
                                    page === offers.meta.current_page 
                                        ? 'bg-blue-600 text-white shadow-xl shadow-blue-500/20 scale-110' 
                                        : 'text-zinc-500 hover:bg-zinc-100 dark:hover:bg-white/5'
                                ]"
                            >
                                {{ page }}
                            </div>
                        </div>

                        <Button
                            variant="ghost"
                            size="icon"
                            class="h-10 w-10 text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-white/5 rounded-xl transition-all"
                            :disabled="offers.meta.current_page >= offers.meta.last_page"
                            @click="onPageChange(offers.meta.current_page + 1)"
                        >
                            <ChevronRight class="h-5 w-5" />
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── Confirmation Overlays ────────────────────────────────────── -->
        <Dialog :open="deleteModal.open" @update:open="deleteModal.open = $event">
            <DialogContent class="bg-white/95 dark:bg-zinc-900/95 backdrop-blur-2xl border-zinc-200/50 dark:border-white/10 rounded-[2rem] shadow-2xl p-8">
                <DialogHeader class="space-y-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-red-600 dark:text-red-400 ring-1 ring-red-500/20 shadow-lg shadow-red-500/5 mx-auto">
                        <Trash2 class="h-6 w-6" />
                    </div>
                    <div class="text-center space-y-2">
                        <DialogTitle class="text-2xl font-black tracking-tight text-zinc-900 dark:text-white">
                            {{ t('common.actions.delete') }}
                        </DialogTitle>
                        <DialogDescription class="text-zinc-500 dark:text-zinc-400 font-medium">
                            {{ t('offers.messages.confirmDelete') }}
                        </DialogDescription>
                    </div>
                </DialogHeader>
                <DialogFooter class="grid grid-cols-2 gap-4 mt-6">
                    <Button 
                        variant="outline" 
                        class="h-12 rounded-2xl font-black uppercase tracking-widest text-[10px] bg-zinc-50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5" 
                        @click="deleteModal.open = false"
                    >
                        {{ t('common.actions.cancel') }}
                    </Button>
                    <Button
                        variant="destructive"
                        class="h-12 rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-lg shadow-red-500/20"
                        :disabled="deleteModal.loading"
                        @click="confirmDelete"
                    >
                        {{ deleteModal.loading ? t('common.loading') : t('common.actions.delete') }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, computed, reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Input } from '@/shared/components/ui/input';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/shared/components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle,
} from '@/shared/components/ui/dialog';
import OfferStageDots from '@/Offers/Components/OfferStageDots.vue';
import OfferKpiStrip from '@/Offers/Components/OfferKpiStrip.vue';
import OfferFiltersBar from '@/Offers/Components/OfferFiltersBar.vue';
import OfferActionsMenu from '@/Offers/Components/OfferActionsMenu.vue';
import {
    FileText, Plus, Search, Eye, CheckCircle, SearchX, X, ChevronLeft, ChevronRight, Trash2,
} from 'lucide-vue-next';
import {
    index as offersIndex,
    show as offerShow,
    create as offerCreate,
    destroy as offerDestroy,
} from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import { formatDate, formatCurrency, formatRelative } from '@/shared/lib/formatters';

const { t } = useI18n();

// ─── Component Types ─────────────────────────────────────────────────────────

interface Offer {
    id: number;
    offer_no: string;
    title: string | null;
    total: number;
    status: string;
    sales_stage: string | null;
    sales_stage_label: string | null;
    sales_stage_percentage: number | null;
    sales_stage_sort_order: number | null;
    sales_stage_color: string | null;
    view_count: number;
    viewed_at: string | null;
    is_confirmed: boolean;
    confirmed_by_name: string | null;
    is_editable: boolean;
    created_at: string;
    customer?: { display_name: string } | null;
    currency?: { symbol: string } | null;
}

interface PaginationMeta {
    current_page: number;
    from: number;
    last_page: number;
    per_page: number;
    to: number;
    total: number;
}

interface Props {
    offers: { data: Offer[]; meta: PaginationMeta };
    summary: { total: number; draft: number; sent: number; avg_stage_percentage: number | null };
    filters: { number: string | null; status: string | null; sales_stage: string | null; sort: string | null };
}

// ─── Interaction Logic ───────────────────────────────────────────────────────

const props = defineProps<Props>();

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: t('offers.title'), href: offersIndex().url, title: t('offers.title') },
];

const salesStageOptions = [
    { value: 'budget_price_indication',                         label: t('offers.salesStages.budget_price_indication') },
    { value: 'offer_created_no_sales_context',                  label: t('offers.salesStages.offer_created_no_sales_context') },
    { value: 'general_contractor_has_order',                    label: t('offers.salesStages.general_contractor_has_order') },
    { value: 'executing_company_has_order_no_competition_info', label: t('offers.salesStages.executing_company_has_order_no_competition_info') },
    { value: 'executing_company_has_order_in_competition',      label: t('offers.salesStages.executing_company_has_order_in_competition') },
    { value: 'verbal_order_commitment',                         label: t('offers.salesStages.verbal_order_commitment') },
    { value: 'written_order_received',                          label: t('offers.salesStages.written_order_received') },
];

const localFilters = reactive({
    number:      props.filters.number      ?? '',
    status:      props.filters.status      ?? '',
    sales_stage: props.filters.sales_stage ?? '',
    sort:        props.filters.sort        ?? 'newest',
});

const hasActiveFilters = computed(
    () => !!localFilters.status || !!localFilters.sales_stage || (!!localFilters.sort && localFilters.sort !== 'newest')
);

const applyFilters = (extra: Record<string, any> = {}) => {
    router.get(offersIndex().url, { ...localFilters, ...extra }, {
        preserveState: true, preserveScroll: true, replace: true,
    });
};

let searchTimeout: ReturnType<typeof setTimeout>;
const handleSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => applyFilters(), 600);
};

const onFiltersChange = (filters: any) => {
    Object.assign(localFilters, filters);
    applyFilters({ page: 1 });
};

const onResetFilters = () => {
    Object.assign(localFilters, { status: '', sales_stage: '', sort: 'newest', number: '' });
    applyFilters({ page: 1 });
};

const onPageChange = (page: number) => applyFilters({ page });
const createOffer  = () => router.visit(offerCreate().url);
const viewOffer    = (id: number) => router.visit(offerShow(id).url);

// ─── Process State ───────────────────────────────────────────────────────────

const deleteModal = reactive({ open: false, id: null as number | null, loading: false });
const onDeleteOffer = (id: number) => { deleteModal.id = id; deleteModal.open = true; };
const confirmDelete = () => {
    if (!deleteModal.id) return;
    deleteModal.loading = true;
    router.delete(offerDestroy(deleteModal.id).url, {
        onFinish: () => { deleteModal.loading = false; deleteModal.open = false; deleteModal.id = null; },
    });
};
</script>
