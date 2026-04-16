<script setup lang="ts">
import { ref, watch, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { ExternalLink, Loader2, AlertCircle, Eye } from 'lucide-vue-next';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogDescription,
} from '@/shared/components/ui/dialog';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetDescription,
} from '@/shared/components/ui/sheet';
import { Badge } from '@/shared/components/ui/badge';

interface StageOffer {
    id: number;
    offerNo: string;
    title: string | null;
    customerName: string;
    status: string;
    statusLabel: string;
    total: number;
    createdAt: string;
    validUntil: string | null;
    pdfConfirmed: boolean;
}

interface Props {
    open: boolean;
    stage: string;
    stageLabel: string;
    percentage: number;
    dateRange?: { start: string; end: string; preset?: string };
}

const props = defineProps<Props>();
const emit = defineEmits<{ 'update:open': [value: boolean] }>();

const { t } = useI18n();

// ─── State ────────────────────────────────────────────────────────────────────
const offers = ref<StageOffer[]>([]);
const page = ref(1);
const lastPage = ref(1);
const total = ref(0);
const loading = ref(false);
const error = ref<string | null>(null);
const sentinel = ref<HTMLElement | null>(null);

// ─── PDF Preview sheet ────────────────────────────────────────────────────────
const previewOpen  = ref(false);
const previewOffer = ref<StageOffer | null>(null);
const pdfLoading   = ref(true);

function openPreview(offer: StageOffer) {
    previewOffer.value = offer;
    pdfLoading.value   = true;
    previewOpen.value  = true;
}

// ─── Stage style map ─────────────────────────────────────────────────────────
const stageStyles: Record<string, { badge: string; dot: string; text: string }> = {
    budget_price_indication:                          { badge: 'bg-slate-500/20 text-slate-300 border-slate-500/30',   dot: 'bg-slate-400',   text: 'text-slate-300' },
    offer_created_no_sales_context:                   { badge: 'bg-blue-500/20 text-blue-300 border-blue-500/30',     dot: 'bg-blue-400',    text: 'text-blue-300' },
    general_contractor_has_order:                     { badge: 'bg-violet-500/20 text-violet-300 border-violet-500/30', dot: 'bg-violet-400', text: 'text-violet-300' },
    executing_company_has_order_no_competition_info:  { badge: 'bg-amber-500/20 text-amber-300 border-amber-500/30',  dot: 'bg-amber-400',   text: 'text-amber-300' },
    executing_company_has_order_in_competition:       { badge: 'bg-orange-500/20 text-orange-300 border-orange-500/30', dot: 'bg-orange-400', text: 'text-orange-300' },
    verbal_order_commitment:                          { badge: 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30', dot: 'bg-emerald-400', text: 'text-emerald-300' },
    written_order_received:                           { badge: 'bg-green-500/20 text-green-300 border-green-500/30',  dot: 'bg-green-400',   text: 'text-green-300' },
};

const stageStyle = () => stageStyles[props.stage] ?? stageStyles['budget_price_indication'];

// ─── Formatting ───────────────────────────────────────────────────────────────
const fmt = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 0, maximumFractionDigits: 0 });
const formatCurrency = (v: number) => fmt.format(v);

const getStatusClass = (status: string) => ({
    sent:  'bg-blue-500/15 text-blue-300 border-blue-500/30',
    draft: 'bg-zinc-500/15 text-zinc-400 border-zinc-500/30',
}[status] ?? 'bg-zinc-500/15 text-zinc-400 border-zinc-500/30');

// ─── Fetch ────────────────────────────────────────────────────────────────────
async function fetchPage(p: number) {
    if (loading.value) return;
    loading.value = true;
    error.value = null;
    try {
        const params = new URLSearchParams({ page: String(p) });
        if (props.dateRange?.start) params.set('start', props.dateRange.start);
        if (props.dateRange?.end)   params.set('end',   props.dateRange.end);

        const res = await fetch(`/dashboard/offers/stage/${props.stage}?${params}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const json = await res.json();
        offers.value = p === 1 ? json.items : [...offers.value, ...json.items];
        page.value = json.page;
        lastPage.value = json.lastPage;
        total.value = json.total;
    } catch (e: any) {
        error.value = e.message ?? 'Unknown error';
    } finally {
        loading.value = false;
    }
}

// ─── Infinite scroll (IntersectionObserver on sentinel div) ──────────────────
let observer: IntersectionObserver | null = null;

function setupObserver() {
    observer?.disconnect();
    if (!sentinel.value) return;
    observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting && !loading.value && page.value < lastPage.value) {
                fetchPage(page.value + 1);
            }
        },
        { threshold: 0.1 },
    );
    observer.observe(sentinel.value);
}

// ─── Lifecycle ────────────────────────────────────────────────────────────────
watch(
    () => props.open,
    (open) => {
        if (open) {
            offers.value = [];
            page.value = 1;
            fetchPage(1);
        } else {
            observer?.disconnect();
        }
    },
    { immediate: true },
);

// Set up observer once sentinel mounts (after first fetch renders rows)
watch(sentinel, (el) => { if (el) setupObserver(); });

onUnmounted(() => observer?.disconnect());
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent
            class="max-h-[85vh] flex flex-col p-0 overflow-hidden border-border/50 bg-card"
            style="max-width: min(64rem, calc(100vw - 2rem))"
        >
            <!-- Header -->
            <DialogHeader class="px-6 pt-6 pb-4 pr-12 border-b border-border/40 shrink-0">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="h-2.5 w-2.5 rounded-full shrink-0 mt-1"
                            :class="stageStyle().dot"
                        />
                        <div>
                            <DialogTitle class="text-base font-semibold leading-tight">
                                {{ stageLabel }}
                            </DialogTitle>
                            <DialogDescription class="mt-0.5 text-xs text-muted-foreground">
                                {{ percentage }}% {{ t('analytics.offers.pipeline.probability', 'win probability') }}
                                · {{ total }} {{ t('analytics.offers.pipeline.offers', 'offers') }}
                            </DialogDescription>
                        </div>
                    </div>
                    <span
                        class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-bold tracking-wider"
                        :class="stageStyle().badge"
                    >
                        {{ percentage }}%
                    </span>
                </div>
            </DialogHeader>

            <!-- Scrollable list -->
            <div class="flex-1 overflow-y-auto">

                <!-- Error state -->
                <div
                    v-if="error"
                    class="flex items-center gap-2 px-6 py-10 text-sm text-destructive"
                >
                    <AlertCircle class="h-4 w-4 shrink-0" />
                    {{ error }}
                </div>

                <!-- Empty state -->
                <div
                    v-else-if="!loading && offers.length === 0"
                    class="py-16 text-center text-sm text-muted-foreground"
                >
                    {{ t('analytics.offers.pipeline.noOffersInStage', 'No offers in this stage for the selected period.') }}
                </div>

                <!-- Offer rows -->
                <ul v-else class="divide-y divide-border/30">
                    <li
                        v-for="offer in offers"
                        :key="offer.id"
                        class="group flex items-center gap-4 px-6 py-3.5 hover:bg-muted/30 transition-colors"
                    >
                        <!-- Offer number -->
                        <Link
                            :href="`/offers/${offer.id}`"
                            class="shrink-0 font-mono text-sm font-medium text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1"
                        >
                            {{ offer.offerNo }}
                            <ExternalLink class="h-3 w-3 opacity-0 group-hover:opacity-60 transition-opacity" />
                        </Link>

                        <!-- Customer + title -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-foreground truncate">{{ offer.customerName }}</p>
                            <p v-if="offer.title" class="text-xs text-muted-foreground truncate">{{ offer.title }}</p>
                        </div>

                        <!-- Status badge -->
                        <span
                            class="shrink-0 inline-flex rounded border px-2 py-0.5 text-xs font-medium"
                            :class="getStatusClass(offer.status)"
                        >{{ offer.statusLabel }}</span>

                        <!-- PDF confirmed dot -->
                        <span
                            v-if="offer.pdfConfirmed"
                            class="shrink-0 h-1.5 w-1.5 rounded-full bg-emerald-400"
                            title="PDF confirmed"
                        />
                        <span v-else class="shrink-0 h-1.5 w-1.5" />

                        <!-- Total -->
                        <p class="shrink-0 font-mono text-sm font-semibold" :class="stageStyle().text">
                            {{ formatCurrency(offer.total) }}
                        </p>

                        <!-- Preview button -->
                        <button
                            class="shrink-0 p-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity hover:bg-white/10 text-muted-foreground hover:text-foreground"
                            :title="t('common.preview', 'Preview')" 
                            @click.stop="openPreview(offer)"
                        >
                            <Eye class="h-3.5 w-3.5" />
                        </button>

                        <!-- Date -->
                        <p class="shrink-0 text-xs tabular-nums text-muted-foreground w-[72px] text-right">
                            {{ offer.createdAt }}
                        </p>
                    </li>
                </ul>

                <!-- Infinite scroll sentinel -->
                <div ref="sentinel" class="h-1" />

                <!-- Loading spinner -->
                <div v-if="loading" class="flex justify-center py-6">
                    <Loader2 class="h-5 w-5 animate-spin text-muted-foreground" />
                </div>

                <!-- End of list -->
                <p
                    v-if="!loading && offers.length > 0 && page >= lastPage"
                    class="py-4 text-center text-xs text-muted-foreground/50"
                >
                    — {{ t('common.endOfList', 'End of list') }} —
                </p>
            </div>
        </DialogContent>
    </Dialog>

    <!-- PDF Preview Sheet -->
    <Sheet v-model:open="previewOpen">
        <SheetContent side="right" class="p-0 flex flex-col" style="max-width: min(56rem, calc(100vw - 2rem))">
            <SheetHeader class="px-5 pt-5 pb-3 border-b border-border/40 shrink-0">
                <SheetTitle class="flex items-center gap-2 text-sm">
                    <span class="font-mono text-blue-400">{{ previewOffer?.offerNo }}</span>
                    <span class="text-muted-foreground font-normal">·</span>
                    <span class="text-foreground truncate">{{ previewOffer?.customerName }}</span>
                </SheetTitle>
                <SheetDescription v-if="previewOffer?.title" class="text-xs truncate">
                    {{ previewOffer.title }}
                </SheetDescription>
            </SheetHeader>

            <!-- iframe -->
            <div class="relative flex-1 min-h-0">
                <div
                    v-if="pdfLoading"
                    class="absolute inset-0 flex items-center justify-center bg-card z-10"
                >
                    <Loader2 class="h-6 w-6 animate-spin text-muted-foreground" />
                </div>
                <iframe
                    v-if="previewOffer"
                    :src="`/api/offers/${previewOffer.id}/pdf#toolbar=0`"
                    class="w-full h-full border-0"
                    @load="pdfLoading = false"
                />
            </div>

            <!-- Footer actions -->
            <div class="px-5 py-3 border-t border-border/40 shrink-0 flex items-center justify-between gap-3">
                <a
                    :href="`/api/offers/${previewOffer?.id}/pdf`"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 text-xs text-blue-400 hover:text-blue-300 transition-colors"
                >
                    <ExternalLink class="h-3 w-3" />
                    {{ t('common.openInNewTab', 'Open in new tab') }}
                </a>
                <Link
                    :href="`/offers/${previewOffer?.id}`"
                    class="inline-flex items-center gap-1.5 text-xs text-muted-foreground hover:text-foreground transition-colors"
                >
                    {{ t('common.viewDetails', 'View full details') }}
                    <ExternalLink class="h-3 w-3" />
                </Link>
            </div>
        </SheetContent>
    </Sheet>
</template>
