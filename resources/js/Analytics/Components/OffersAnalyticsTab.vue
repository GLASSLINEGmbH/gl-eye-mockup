<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { ArrowRight, ChevronRight, Users, FileText, ExternalLink, Trophy } from 'lucide-vue-next';
import type { OffersAnalyticsData, StatusDistributionData, DateRange } from '../Types';
import KpiCard from './KpiCard.vue';
import OffersTrendChart from './Charts/OffersTrendChart.vue';
import RevenueTrendChart from './Charts/RevenueTrendChart.vue';
import StageOffersDialog from './StageOffersDialog.vue';
import GaugeChart from './Charts/GaugeChart.vue';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/shared/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Button } from '@/shared/components/ui/button';

interface Props {
    data: OffersAnalyticsData;
    loading?: boolean;
    dateRange?: DateRange;
}

const props = defineProps<Props>();
const { t } = useI18n();

// ─── Stage dialog ─────────────────────────────────────────────────────────────
const dialogOpen = ref(false);
const selectedStage = ref<StatusDistributionData | null>(null);

function openStageDialog(stage: StatusDistributionData) {
    selectedStage.value = stage;
    dialogOpen.value = true;
}

// ─── Stage config ────────────────────────────────────────────────────────────

interface StageStyle {
    gradient: string;
    badge: string;
    border: string;
    glow: string;
    text: string;
    dot: string;
}

const stageStyles: Record<string, StageStyle> = {
    budget_price_indication: {
        gradient: 'from-slate-500/20 to-slate-600/5',
        badge: 'bg-slate-500/20 text-slate-300 border-slate-500/30',
        border: 'border-slate-500/25',
        glow: 'hover:shadow-slate-500/15',
        text: 'text-slate-300',
        dot: 'bg-slate-400',
    },
    offer_created_no_sales_context: {
        gradient: 'from-blue-500/20 to-blue-600/5',
        badge: 'bg-blue-500/20 text-blue-300 border-blue-500/30',
        border: 'border-blue-500/25',
        glow: 'hover:shadow-blue-500/15',
        text: 'text-blue-300',
        dot: 'bg-blue-400',
    },
    general_contractor_has_order: {
        gradient: 'from-violet-500/20 to-violet-600/5',
        badge: 'bg-violet-500/20 text-violet-300 border-violet-500/30',
        border: 'border-violet-500/25',
        glow: 'hover:shadow-violet-500/15',
        text: 'text-violet-300',
        dot: 'bg-violet-400',
    },
    executing_company_has_order_no_competition_info: {
        gradient: 'from-amber-500/20 to-amber-600/5',
        badge: 'bg-amber-500/20 text-amber-300 border-amber-500/30',
        border: 'border-amber-500/25',
        glow: 'hover:shadow-amber-500/15',
        text: 'text-amber-300',
        dot: 'bg-amber-400',
    },
    executing_company_has_order_in_competition: {
        gradient: 'from-orange-500/20 to-orange-600/5',
        badge: 'bg-orange-500/20 text-orange-300 border-orange-500/30',
        border: 'border-orange-500/25',
        glow: 'hover:shadow-orange-500/15',
        text: 'text-orange-300',
        dot: 'bg-orange-400',
    },
    verbal_order_commitment: {
        gradient: 'from-emerald-500/20 to-emerald-600/5',
        badge: 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
        border: 'border-emerald-500/25',
        glow: 'hover:shadow-emerald-500/15',
        text: 'text-emerald-300',
        dot: 'bg-emerald-400',
    },
    written_order_received: {
        gradient: 'from-green-500/20 to-green-600/5',
        badge: 'bg-green-500/20 text-green-300 border-green-500/30',
        border: 'border-green-500/25',
        glow: 'hover:shadow-green-500/15',
        text: 'text-green-300',
        dot: 'bg-green-400',
    },
};

const getStyle = (stage: string): StageStyle =>
    stageStyles[stage] ?? stageStyles['budget_price_indication'];

// ─── Computed ─────────────────────────────────────────────────────────────────

const sortedStages = computed<StatusDistributionData[]>(() =>
    [...props.data.chartData.statusDistribution].sort((a, b) => a.sortOrder - b.sortOrder),
);

const totalPipelineValue = computed(() =>
    sortedStages.value.reduce((sum, s) => sum + (s.totalValue ?? 0), 0),
);

const totalPipelineCount = computed(() =>
    sortedStages.value.reduce((sum, s) => sum + s.count, 0),
);

const maxStageCount = computed(() =>
    Math.max(...sortedStages.value.map(s => s.count), 1),
);

// ─── Formatting ───────────────────────────────────────────────────────────────

const fmt = new Intl.NumberFormat('de-DE', {
    style: 'currency',
    currency: 'EUR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
});

const formatCurrency = (v: number) => fmt.format(v);

const getStatusBadgeClass = (status: string) => {
    const map: Record<string, string> = {
        sent: 'bg-blue-500/15 text-blue-300 border-blue-500/30',
        draft: 'bg-zinc-500/15 text-zinc-400 border-zinc-500/30',
    };
    return map[status] ?? 'bg-zinc-500/15 text-zinc-400 border-zinc-500/30';
};

const getStatusLabel = (status: string, label: string) => label;

const avgWinRate = computed(() => {
    if (!props.data.tableData?.topPerformers || props.data.tableData.topPerformers.length === 0) return 0;
    return props.data.tableData.topPerformers.reduce((sum, p) => sum + (p.winRate ?? 0), 0) / props.data.tableData.topPerformers.length;
});

const showConfigurator = ref(false);

defineExpose({
    openConfigurator: () => {
        showConfigurator.value = true;
    }
});
</script>

<template>
    <div class="space-y-6 pb-10">
        <!-- TOP SECTION: KPI STRIP & GAUGES -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- KPIs (takes 8 cols) -->
            <div class="lg:col-span-8 glass-card overflow-hidden">
                <div class="p-4 border-b border-white/5 flex items-center justify-between bg-white/5">
                    <div class="flex items-center gap-2">
                        <FileText class="w-4 h-4 text-white/55" />
                        <span class="text-[10px] font-black uppercase tracking-widest text-white/60">{{ t('analytics.headers.pipelineIntelligence') }}</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <KpiCard
                            v-for="(card, i) in data.kpiCards"
                            :key="card.label"
                            :data="card"
                            :index="i"
                            :loading="loading"
                        />
                    </div>
                </div>
            </div>

            <!-- Gauges (takes 4 cols) -->
            <div class="lg:col-span-4 grid grid-cols-2 gap-6">
                <div class="glass-card p-6 flex flex-col items-center justify-center">
                    <GaugeChart 
                        :value="Math.round(avgWinRate)" 
                        unit="%" 
                        label="Win-Rate (ø)" 
                        color="#10b981" 
                    />
                </div>
                <div class="glass-card p-6 flex flex-col items-center justify-center">
                    <GaugeChart 
                        :value="Math.round((totalPipelineValue / 2000000) * 100)" 
                        unit="%" 
                        label="Pipeline-Ziel" 
                        color="#71717a" 
                    />
                </div>
            </div>
        </section>

        <!-- MIDDLE SECTION: PIPELINE -->
        <section class="glass-card flex flex-col overflow-hidden">
            <div class="p-4 border-b border-white/5 bg-white/5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <FileText class="h-4 w-4 text-white/55" />
                    <span class="text-[10px] font-black uppercase tracking-widest text-white/60">{{ t('analytics.headers.salesStageDistribution') }}</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-[10px] font-black uppercase tracking-widest text-white/20">Total Velocity:</span>
                    <span class="text-sm font-black text-white">{{ formatCurrency(totalPipelineValue) }}</span>
                </div>
            </div>

            <div class="p-6">
                <!-- Empty state -->
                <p v-if="sortedStages.length === 0" class="py-10 text-center text-sm text-muted-foreground">
                    {{ t('analytics.offers.pipeline.noData') }}
                </p>

                <!-- Pipeline auto-fill grid -->
                <div v-else class="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-7">
                    <div
                        v-for="(stage, idx) in sortedStages"
                        :key="stage.salesStage"
                        :class="[
                            'relative min-h-[172px] cursor-pointer overflow-hidden rounded-xl border p-4 transition-all duration-300',
                            'bg-gradient-to-br shadow-lg',
                            getStyle(stage.salesStage).gradient,
                            getStyle(stage.salesStage).border,
                            getStyle(stage.salesStage).glow,
                        ]"
                        @click="openStageDialog(stage)"
                    >
                        <div class="absolute inset-0 bg-black/55"></div>
                        <div class="space-y-3">
                            <div class="relative flex items-center justify-between">
                                <span :class="['rounded px-1.5 py-0.5 text-[10px] font-black border', getStyle(stage.salesStage).badge]">
                                    {{ stage.percentage }}%
                                </span>
                                <div class="h-1.5 w-1.5 rounded-full" :class="getStyle(stage.salesStage).dot"></div>
                            </div>
                            <div class="relative">
                                <p :class="['truncate text-[10px] font-black uppercase tracking-widest', getStyle(stage.salesStage).text]" :title="stage.label">
                                    {{ stage.label }}
                                </p>
                                <p class="mt-1 text-xl font-bold text-white">{{ stage.count }}</p>
                            </div>
                            <p :class="['relative text-sm font-black', getStyle(stage.salesStage).text]">{{ formatCurrency(stage.totalValue) }}</p>
                        </div>
                        
                        <!-- Mini bar -->
                        <div class="absolute bottom-0 left-0 right-0 h-1 overflow-hidden rounded-b-xl bg-white/5">
                            <div
                                class="h-full transition-all duration-700 opacity-60"
                                :class="getStyle(stage.salesStage).dot"
                                :style="`width: ${Math.round((stage.count / maxStageCount) * 100)}%`"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BOTTOM SECTION: CHARTS & TABLES -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-12 grid gap-6 md:grid-cols-2">
                <OffersTrendChart :data="data.chartData.offersTrend" :loading="loading" />
                <RevenueTrendChart :data="data.chartData.revenueTrend" :loading="loading" />
            </div>

            <!-- Top Performers -->
            <div class="lg:col-span-5 glass-card overflow-hidden">
                <div class="p-4 border-b border-white/5 bg-white/5 flex items-center gap-2">
                    <Trophy class="h-4 w-4 text-white/55" />
                    <span class="text-[10px] font-black uppercase tracking-widest text-white/60">{{ t('analytics.headers.highPerformanceLeaders') }}</span>
                </div>
                <div class="p-0 overflow-x-auto">
                    <Table>
                        <TableHeader>
                            <TableRow class="border-border/5 hover:bg-transparent">
                                <TableHead class="pl-6 h-10 text-[10px] uppercase tracking-widest">{{ t('analytics.offers.leaderboard.user') }}</TableHead>
                                <TableHead class="text-right h-10 text-[10px] uppercase tracking-widest">{{ t('analytics.offers.leaderboard.revenue') }}</TableHead>
                                <TableHead class="text-right pr-6 h-10 text-[10px] uppercase tracking-widest">Rate</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="performer in data.tableData.topPerformers.slice(0, 5)"
                                :key="performer.userId"
                                class="group border-b border-white/5 hover:bg-white/5 transition-colors"
                            >
                                <TableCell class="pl-6 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-6 w-6 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-[8px] font-black">
                                            {{ performer.userName.split(' ').map(n => n[0]).join('') }}
                                        </div>
                                        <span class="text-[12px] font-bold text-white">{{ performer.userName }}</span>
                                    </div>
                                </TableCell>
                                <TableCell class="text-right font-mono text-[11px] text-emerald-400">
                                    {{ formatCurrency(performer.totalRevenue) }}
                                </TableCell>
                                <TableCell class="text-right pr-6">
                                    <span class="text-[10px] font-black text-white/75">{{ performer.winRate }}%</span>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- Recent Offers -->
            <div class="lg:col-span-7 glass-card overflow-hidden">
                <div class="p-4 border-b border-white/5 bg-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <FileText class="h-4 w-4 text-white/55" />
                        <span class="text-[10px] font-black uppercase tracking-widest text-white/60">{{ t('analytics.headers.livePipelineFeed') }}</span>
                    </div>
                </div>
                <div class="p-0 overflow-x-auto">
                    <Table>
                        <TableHeader>
                            <TableRow class="border-border/5 hover:bg-transparent">
                                <TableHead class="pl-6 h-10 text-[10px] uppercase tracking-widest">Offer</TableHead>
                                <TableHead class="h-10 text-[10px] uppercase tracking-widest">Customer</TableHead>
                                <TableHead class="text-right h-10 text-[10px] uppercase tracking-widest">Value</TableHead>
                                <TableHead class="text-right pr-6 h-10 text-[10px] uppercase tracking-widest">Status</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="offer in data.tableData.recentOffers.slice(0, 6)"
                                :key="offer.id"
                                class="group border-b border-white/5 hover:bg-white/5 transition-colors"
                            >
                                <TableCell class="pl-6 py-3">
                                    <Link :href="`/offers/${offer.id}`" class="text-[12px] font-black text-white hover:underline">
                                        {{ offer.offerNo }}
                                    </Link>
                                </TableCell>
                                <TableCell class="text-[12px] text-white/60 truncate max-w-[150px]">
                                    {{ offer.customerName }}
                                </TableCell>
                                <TableCell class="text-right font-mono text-[11px] font-bold text-white">
                                    {{ formatCurrency(offer.total) }}
                                </TableCell>
                                <TableCell class="text-right pr-6">
                                    <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-white/5 border border-white/10">
                                        <div v-if="offer.salesStage" class="h-1 w-1 rounded-full" :class="getStyle(offer.salesStage).dot"></div>
                                        <span class="text-[9px] font-black uppercase text-white/40">{{ offer.statusLabel }}</span>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>
        </section>
    </div>

    <!-- Stage drill-down dialog -->
    <StageOffersDialog
        v-if="selectedStage"
        v-model:open="dialogOpen"
        :stage="selectedStage.salesStage"
        :stage-label="selectedStage.label"
        :percentage="selectedStage.percentage"
        :date-range="dateRange"
    />

    <!-- Minimal Configurator Placeholder for Consistency -->
    <Transition 
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="opacity-0 scale-95"
        enter-to-class="opacity-100 scale-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="opacity-100 scale-100"
        leave-to-class="opacity-0 scale-95"
    >
        <div
            v-if="showConfigurator"
            class="fixed inset-0 z-[100] flex items-center justify-center p-6 backdrop-blur-2xl bg-slate-950/80"
        >
            <div class="w-full max-w-xl glass-card border-white/10 border p-8 flex flex-col items-center text-center">
                <FileText class="mb-4 h-12 w-12 text-white/40" />
                <h2 class="text-2xl font-black text-white mb-2">Offers Configuration</h2>
                <p class="text-white/40 text-sm mb-6">Pipeline KPI customization will be available in the next update.</p>
                <Button class="rounded-xl border border-white/10 bg-white/[0.05] px-8 font-bold text-white hover:bg-white/[0.09]" @click="showConfigurator = false">
                    Close
                </Button>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
/* Pipeline card gradient helper — Tailwind JIT needs the classes in markup */
</style>
