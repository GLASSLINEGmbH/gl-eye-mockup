<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { BarChart3, MapPinned, Plus, Trash2, Trophy } from 'lucide-vue-next';
import VisitTrendChart from './Charts/VisitTrendChart.vue';
import VisitTypeDistributionChart from './Charts/VisitTypeDistributionChart.vue';
import KpiCard from './KpiCard.vue';
import SellerLeaderboardTable from './SellerLeaderboardTable.vue';
import MapView from '@/Maps/Components/MapView.vue';
import VisitDetailDialog from '@/Maps/Components/VisitDetailDialog.vue';
import MyActivityDialog from '@/Maps/Components/MyActivityDialog.vue';
import { Button } from '@/shared/components/ui/button';
import type { DateRange, GoalConfig, GoalMetricId, MapsAnalyticsData, SellerPerformance } from '../Types';

interface Props {
    data: MapsAnalyticsData;
    dateRange?: DateRange | null;
    loading?: boolean;
    googleMapsApiKey: string;
}

type GoalGroup = 'internal' | 'external';

const props = withDefaults(defineProps<Props>(), {
    dateRange: null,
    loading: false,
});

const { t, locale } = useI18n();

const colorConfig = {
    blue: { color: '#3b82f6', label: t('maps.types.customer') },
    yellow: { color: '#eab308', label: t('maps.types.lead') },
};

const GOAL_STORAGE_KEY = 'maps-analytics-goal-targets-v3';
const defaultGoals: GoalConfig[] = [
    { id: 'goal-1', metricId: 'on_site_visit', target: 35 },
    { id: 'goal-2', metricId: 'telephone', target: 25 },
    { id: 'goal-3', metricId: 'email', target: 20 },
    { id: 'goal-4', metricId: 'online_meeting', target: 15 },
];
const defaultGoalGroups = () => ({
    internal: defaultGoals.map((goal) => ({ ...goal })),
    external: defaultGoals.map((goal) => ({ ...goal, id: `${goal.id}-external` })),
});

const selectedSeller = ref<SellerPerformance | null>(null);
const showActivityDialog = ref(false);
const activityMode = ref<'user' | 'global'>('user');
const activityIsExternal = ref(false);
const selectedVisitable = ref<any>(null);
const showVisitDialog = ref(false);
const showGoalEditor = ref(false);
const activeGoalGroup = ref<GoalGroup>('internal');
const editorGoalGroup = ref<GoalGroup>('internal');
const goalConfigsByGroup = ref<Record<GoalGroup, GoalConfig[]>>(defaultGoalGroups());
const mapViewRef = ref<any>(null);

const numberFormatter = computed(() => new Intl.NumberFormat(locale.value === 'de' ? 'de-DE' : 'en-US'));
const percentageFormatter = (value: number) =>
    new Intl.NumberFormat(locale.value === 'de' ? 'de-DE' : 'en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);

const internalLeaderboard = computed(() => props.data.tableData.internalLeaderboard ?? props.data.tableData.leaderboard ?? []);
const externalLeaderboard = computed(() => props.data.tableData.externalLeaderboard ?? []);
const allSellers = computed(() => [...internalLeaderboard.value, ...externalLeaderboard.value]);

const sellersByGroup = computed<Record<GoalGroup, SellerPerformance[]>>(() => ({
    internal: internalLeaderboard.value,
    external: externalLeaderboard.value,
}));

const goalMetricOptions = computed(() => [
    { id: 'on_site_visit' as GoalMetricId, label: t('analytics.maps.goalOptions.onSiteVisit.label'), description: t('analytics.maps.goalOptions.onSiteVisit.description') },
    { id: 'telephone' as GoalMetricId, label: t('analytics.maps.goalOptions.telephone.label'), description: t('analytics.maps.goalOptions.telephone.description') },
    { id: 'email' as GoalMetricId, label: t('analytics.maps.goalOptions.email.label'), description: t('analytics.maps.goalOptions.email.description') },
    { id: 'online_meeting' as GoalMetricId, label: t('analytics.maps.goalOptions.onlineMeeting.label'), description: t('analytics.maps.goalOptions.onlineMeeting.description') },
    { id: 'other' as GoalMetricId, label: t('analytics.maps.goalOptions.other.label'), description: t('analytics.maps.goalOptions.other.description') },
    { id: 'totalVisits' as GoalMetricId, label: t('analytics.maps.goalOptions.totalInteractions.label'), description: t('analytics.maps.goalOptions.totalInteractions.description') },
    { id: 'customerVisits' as GoalMetricId, label: t('analytics.maps.goalOptions.customerContacts.label'), description: t('analytics.maps.goalOptions.customerContacts.description') },
    { id: 'leadVisits' as GoalMetricId, label: t('analytics.maps.goalOptions.leadContacts.label'), description: t('analytics.maps.goalOptions.leadContacts.description') },
    { id: 'protocolsCompleted' as GoalMetricId, label: t('analytics.maps.goalOptions.protocols.label'), description: t('analytics.maps.goalOptions.protocols.description') },
    { id: 'boxesDistributed' as GoalMetricId, label: t('analytics.maps.goalOptions.boxes.label'), description: t('analytics.maps.goalOptions.boxes.description') },
]);

const getSellerMetricValue = (seller: SellerPerformance, metricId: GoalMetricId): number => {
    switch (metricId) {
        case 'totalVisits':
            return seller.totalVisits;
        case 'customerVisits':
            return seller.customerVisits;
        case 'leadVisits':
            return seller.leadVisits;
        case 'protocolsCompleted':
            return Math.round((seller.totalVisits * seller.noteCompletionRate) / 100);
        case 'boxesDistributed':
            return seller.boxesDistributed;
        case 'on_site_visit':
            return seller.onSiteVisits;
        case 'telephone':
            return seller.telephoneCalls;
        case 'email':
            return seller.emailInteractions;
        case 'online_meeting':
            return seller.onlineMeetings;
        case 'other':
            return seller.otherInteractions;
        default:
            return 0;
    }
};

const getMetricActualValue = (metricId: GoalMetricId, group: GoalGroup): number => {
    return sellersByGroup.value[group].reduce((sum, seller) => sum + getSellerMetricValue(seller, metricId), 0);
};

const getMetricTargetValue = (config: GoalConfig, group: GoalGroup): number => {
    return config.target * sellersByGroup.value[group].length;
};

const currentGoalConfigs = computed(() => goalConfigsByGroup.value[activeGoalGroup.value]);
const currentGoalSellers = computed(() => sellersByGroup.value[activeGoalGroup.value]);
const currentGoalSellerCount = computed(() => currentGoalSellers.value.length);
const currentGoalGroupLabel = computed(() =>
    activeGoalGroup.value === 'internal'
        ? t('analytics.maps.sections.internalLeaderboard.eyebrow')
        : t('analytics.maps.sections.externalLeaderboard.eyebrow'),
);
const currentGoalTotalVisits = computed(() =>
    currentGoalSellers.value.reduce((sum, seller) => sum + seller.totalVisits, 0),
);

const goalCards = computed(() => {
    return currentGoalConfigs.value
        .map((config) => {
            const option = goalMetricOptions.value.find((metric) => metric.id === config.metricId);
            if (!option) {
                return null;
            }

            const actual = getMetricActualValue(config.metricId, activeGoalGroup.value);
            const target = getMetricTargetValue(config, activeGoalGroup.value);
            const progress = target > 0 ? Math.round((actual / target) * 100) : 0;

            return {
                id: config.id,
                label: option.id,
                displayLabel: option.label,
                value: `${percentageFormatter(progress)}%`,
                trend: progress >= 100 ? 'up' : progress >= 70 ? 'neutral' : 'down',
                trendValue: `${actual} / ${target}`,
                description: t('analytics.maps.monthlyTarget'),
                helperText: `${option.description} · ${currentGoalSellerCount.value} ${t('analytics.maps.goalDialog.sellersMultiplier')}`,
            };
        })
        .filter(Boolean);
});

const rangeLabel = computed(() => {
    if (!props.dateRange?.start || !props.dateRange?.end) {
        return t('analytics.dateRange.last30Days');
    }

    const formatter = new Intl.DateTimeFormat(locale.value === 'de' ? 'de-DE' : 'en-US', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });

    return `${formatter.format(new Date(props.dateRange.start))} - ${formatter.format(new Date(props.dateRange.end))}`;
});

const computedMarkers = computed(() => {
    return props.data.mapData.map((point) => ({
        id: point.visitable_id,
        type: point.visitable_type,
        lat: point.lat,
        lng: point.lng,
        label: `${point.visit_count} ${point.visit_count === 1 ? t('analytics.visit') : t('analytics.visits')}`,
        colors: [point.visitable_type === 'customer' ? 'blue' : 'yellow'],
        assigned_user: point.assigned_user_name,
    }));
});

const loadGoals = () => {
    if (typeof window === 'undefined') {
        return;
    }

    const rawValue = window.localStorage.getItem(GOAL_STORAGE_KEY);
    if (!rawValue) {
        return;
    }

    try {
        const parsed = JSON.parse(rawValue);
        if (Array.isArray(parsed) && parsed.length > 0) {
            if (Array.isArray(parsed)) {
                goalConfigsByGroup.value = {
                    internal: parsed.filter((item) => item.metricId && Number(item.target) >= 0),
                    external: defaultGoals.map((goal) => ({ ...goal, id: `${goal.id}-external` })),
                };
                return;
            }

            if (parsed && typeof parsed === 'object') {
                goalConfigsByGroup.value = {
                    internal: Array.isArray(parsed.internal) ? parsed.internal.filter((item: GoalConfig) => item.metricId && Number(item.target) >= 0) : defaultGoalGroups().internal,
                    external: Array.isArray(parsed.external) ? parsed.external.filter((item: GoalConfig) => item.metricId && Number(item.target) >= 0) : defaultGoalGroups().external,
                };
            }
        }
    } catch {
        goalConfigsByGroup.value = defaultGoalGroups();
    }
};

const saveGoals = () => {
    if (typeof window === 'undefined') {
        return;
    }

    window.localStorage.setItem(GOAL_STORAGE_KEY, JSON.stringify(goalConfigsByGroup.value));
};

const openGoalEditor = () => {
    editorGoalGroup.value = activeGoalGroup.value;
    showGoalEditor.value = true;
};

const closeGoalEditor = () => {
    showGoalEditor.value = false;
};

const addGoal = () => {
    const firstMetric = goalMetricOptions.value[0];
    goalConfigsByGroup.value[editorGoalGroup.value].push({
        id: `goal-${Date.now()}-${Math.round(Math.random() * 1000)}`,
        metricId: firstMetric.id,
        target: 10,
    });
};

const removeGoal = (id: string) => {
    goalConfigsByGroup.value[editorGoalGroup.value] = goalConfigsByGroup.value[editorGoalGroup.value].filter((goal) => goal.id !== id);
};

const handleSellerClick = (seller: SellerPerformance) => {
    selectedSeller.value = seller;
    activityMode.value = 'user';
    showActivityDialog.value = true;
};

const handleViewGlobal = (isExternal: boolean) => {
    activityMode.value = 'global';
    activityIsExternal.value = isExternal;
    selectedSeller.value = null;
    showActivityDialog.value = true;
};

const handleMarkerClick = (marker: any) => {
    selectedVisitable.value = {
        id: marker.id,
        type: marker.type,
        lat: marker.lat,
        lng: marker.lng,
        assigned_user: marker.assigned_user,
    };
    showVisitDialog.value = true;
};

const handleViewPointFromVisit = (point: { id: number; type: string }) => {
    console.log('View point from visit:', point);
};

const handleEditVisitFromDialog = (visit: any) => {
    console.log('Edit visit:', visit);
};

watch(goalConfigsByGroup, () => {
    saveGoals();
}, { deep: true });

onMounted(() => {
    loadGoals();
    window.addEventListener('ai-action', handleAiAction);
});

onUnmounted(() => {
    window.removeEventListener('ai-action', handleAiAction);
});

const handleAiAction = (event: Event) => {
    const customEvent = event as CustomEvent;
    if (customEvent.detail?.action === 'show_customer_on_map') {
        const payload = customEvent.detail.payload;
        console.log("AI ACTION RECEVIED in Map:", payload);
        
        if (payload && payload.lat && payload.lng) {
            // Scroll down to the map component first
            const mapCard = document.querySelector('.h-\\[420px\\]');
            if (mapCard) {
                mapCard.parentElement?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Wait a tiny bit for the smooth scroll, then command the map to zoom!
            setTimeout(() => {
                console.log("Checking mapViewRef:", mapViewRef.value);
                if (mapViewRef.value && typeof mapViewRef.value.focusLocation === 'function') {
                    console.log("Focusing map to:", payload.lat, payload.lng);
                    mapViewRef.value.focusLocation(payload.lat, payload.lng, 18);
                } else {
                    console.error("MapView reference or focusLocation method is missing!", mapViewRef.value);
                }
            }, 300);
        } else {
            console.error("Payload missing lat/lng coordinates in Map:", payload);
        }
    }
};

defineExpose({
    openConfigurator: () => {
        openGoalEditor();
    },
});
</script>

<template>
    <div class="space-y-6 pb-10">
        <section class="glass-card overflow-hidden">
            <div class="border-b border-white/5 bg-white/5 px-5 py-4">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <BarChart3 class="h-4 w-4 text-white/55" />
                            <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('analytics.maps.sections.monthlyGoals.eyebrow') }}</p>
                        </div>
                        <h2 class="mt-2 text-2xl font-black text-white">{{ t('analytics.maps.sections.monthlyGoals.title') }}</h2>
                        <p class="mt-2 max-w-3xl text-sm text-white/50">
                            {{ t('analytics.maps.sections.monthlyGoals.description', { range: rangeLabel }) }}
                        </p>
                    </div>

                    <Button
                        class="rounded-xl border border-white/10 bg-white/[0.05] text-white hover:bg-white/[0.09]"
                        @click="openGoalEditor"
                    >
                        <Plus class="mr-2 h-4 w-4" />
                        {{ t('analytics.maps.actions.editGoals') }}
                    </Button>
                </div>
            </div>

            <div class="p-5">
                <div class="mb-4 flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                        :class="activeGoalGroup === 'internal' ? 'border border-white/12 bg-black/70 text-white' : 'bg-white/5 text-white/70 hover:bg-white/10'"
                        @click="activeGoalGroup = 'internal'"
                    >
                        {{ t('analytics.maps.sections.internalLeaderboard.eyebrow') }}
                    </button>
                    <button
                        type="button"
                        class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                        :class="activeGoalGroup === 'external' ? 'border border-white/12 bg-black/70 text-white' : 'bg-white/5 text-white/70 hover:bg-white/10'"
                        @click="activeGoalGroup = 'external'"
                    >
                        {{ t('analytics.maps.sections.externalLeaderboard.eyebrow') }}
                    </button>
                    <p class="text-xs text-white/45">
                        {{ t('analytics.maps.goalDialog.groupSummary', { group: currentGoalGroupLabel, count: currentGoalSellerCount }) }}
                    </p>
                </div>

                <div v-if="goalCards.length" class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <KpiCard
                        v-for="(goal, index) in goalCards"
                        :key="goal.id"
                        :data="goal"
                        :index="index"
                    />
                </div>

                <div v-else class="rounded-2xl border border-dashed border-white/10 bg-black/20 px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-white">{{ t('analytics.maps.sections.monthlyGoals.emptyTitle') }}</p>
                    <p class="mt-2 text-sm text-white/45">
                        {{ t('analytics.maps.sections.monthlyGoals.emptyDescription') }}
                    </p>
                </div>
            </div>
        </section>

        <section class="space-y-6">
            <div class="glass-card overflow-hidden">
                <div class="border-b border-white/5 bg-white/5 px-5 py-4">
                    <div class="flex items-center gap-2">
                        <Trophy class="h-4 w-4 text-white/55" />
                        <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('analytics.maps.sections.internalLeaderboard.eyebrow') }}</p>
                    </div>
                    <h3 class="mt-2 text-xl font-black text-white">{{ t('analytics.maps.sections.internalLeaderboard.title') }}</h3>
                    <p class="mt-2 text-sm text-white/50">
                        {{ t('analytics.maps.sections.internalLeaderboard.description') }}
                    </p>
                </div>
                <div class="p-5">
                    <SellerLeaderboardTable
                        :data="internalLeaderboard"
                        :loading="loading"
                        title-key="analytics.maps.leaderboard.internalTitle"
                        :description="t('analytics.maps.sections.internalLeaderboard.tableDescription')"
                        :hide-header="true"
                        :goal-configs="goalConfigsByGroup.internal"
                        goal-group="internal"
                        @seller-click="handleSellerClick"
                        @view-global="handleViewGlobal(false)"
                    />
                </div>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="border-b border-white/5 bg-white/5 px-5 py-4">
                    <div class="flex items-center gap-2">
                        <Trophy class="h-4 w-4 text-white/55" />
                        <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('analytics.maps.sections.externalLeaderboard.eyebrow') }}</p>
                    </div>
                    <h3 class="mt-2 text-xl font-black text-white">{{ t('analytics.maps.sections.externalLeaderboard.title') }}</h3>
                    <p class="mt-2 text-sm text-white/50">
                        {{ t('analytics.maps.sections.externalLeaderboard.description') }}
                    </p>
                </div>
                <div class="p-5">
                    <SellerLeaderboardTable
                        :data="externalLeaderboard"
                        :loading="loading"
                        title-key="analytics.maps.leaderboard.externalTitle"
                        :description="t('analytics.maps.sections.externalLeaderboard.tableDescription')"
                        :hide-header="true"
                        :goal-configs="goalConfigsByGroup.external"
                        goal-group="external"
                        @seller-click="handleSellerClick"
                        @view-global="handleViewGlobal(true)"
                    />
                </div>
            </div>
        </section>

        <section class="glass-card overflow-hidden">
            <div class="border-b border-white/5 bg-white/5 px-5 py-4">
                <div class="flex items-center gap-2">
                    <MapPinned class="h-4 w-4 text-white/55" />
                    <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('analytics.maps.sections.map.eyebrow') }}</p>
                </div>
                <h3 class="mt-2 text-xl font-black text-white">{{ t('analytics.maps.sections.map.title') }}</h3>
                <p class="mt-2 text-sm text-white/50">
                    {{ t('analytics.maps.sections.map.description') }}
                </p>
            </div>

            <div class="relative h-[420px] xl:h-[480px]">
                <MapView
                    ref="mapViewRef"
                    :points="computedMarkers"
                    :heat-points="data.mapData"
                    :selected-colors="['blue', 'yellow']"
                    :color-config="colorConfig"
                    :is-loading="loading"
                    :api-key="googleMapsApiKey"
                    auto-heatmap
                    @marker-click="handleMarkerClick"
                />

                <div class="absolute left-4 top-4 z-10">
                    <div class="glass-card border-white/10 px-4 py-3">
                        <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('analytics.maps.sections.map.activityInRange') }}</p>
                        <p class="mt-1 text-2xl font-black text-white">{{ numberFormatter.format(currentGoalTotalVisits) }}</p>
                        <p class="mt-1 text-xs text-white/50">{{ t('analytics.maps.sections.map.documentedInteractions') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <div class="glass-card p-5">
                <VisitTrendChart :data="data.chartData.visitTrends" :loading="loading" />
            </div>
            <div class="glass-card p-5">
                <VisitTypeDistributionChart :data="data.chartData.visitTypeDistribution" :loading="loading" />
            </div>
        </section>

        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    v-if="showGoalEditor"
                    class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-950/80 p-6 backdrop-blur-xl"
                    @click.self="closeGoalEditor"
                >
                    <div
                        class="glass-card relative z-[10000] w-full max-w-5xl overflow-hidden border border-white/10 pointer-events-auto"
                        @click.stop
                        @mousedown.stop
                    >
                        <div class="border-b border-white/5 bg-white/5 px-6 py-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-[10px] font-black uppercase tracking-widest text-white/35">{{ t('analytics.maps.goalDialog.eyebrow') }}</p>
                                    <h3 class="mt-2 text-2xl font-black text-white">{{ t('analytics.maps.goalDialog.title') }}</h3>
                                    <p class="mt-2 text-sm text-white/50">
                                        {{ t('analytics.maps.goalDialog.description') }}
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    class="inline-flex h-10 items-center justify-center rounded-xl bg-white/5 px-4 text-sm font-semibold text-white transition hover:bg-white/10"
                                    @click="closeGoalEditor"
                                >
                                    {{ t('analytics.maps.goalDialog.close') }}
                                </button>
                            </div>
                        </div>

                        <div class="space-y-4 p-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                                    :class="editorGoalGroup === 'internal' ? 'border border-white/12 bg-black/70 text-white' : 'bg-white/5 text-white/70 hover:bg-white/10'"
                                    @click="editorGoalGroup = 'internal'"
                                >
                                    {{ t('analytics.maps.sections.internalLeaderboard.eyebrow') }}
                                </button>
                                <button
                                    type="button"
                                    class="rounded-xl px-4 py-2 text-sm font-semibold transition"
                                    :class="editorGoalGroup === 'external' ? 'border border-white/12 bg-black/70 text-white' : 'bg-white/5 text-white/70 hover:bg-white/10'"
                                    @click="editorGoalGroup = 'external'"
                                >
                                    {{ t('analytics.maps.sections.externalLeaderboard.eyebrow') }}
                                </button>
                            </div>
                            <div
                                v-for="goal in goalConfigsByGroup[editorGoalGroup]"
                                :key="goal.id"
                                class="grid grid-cols-1 gap-3 rounded-2xl border border-white/10 bg-black/20 p-4 lg:grid-cols-[1.4fr_180px_auto]"
                            >
                                <label class="flex flex-col gap-2 text-sm text-white/55">
                                    <span>{{ t('analytics.maps.goalDialog.kpiLabel') }}</span>
                                    <select
                                        v-model="goal.metricId"
                                        class="h-11 rounded-xl border border-white/10 bg-slate-950 px-3 text-sm text-white outline-none"
                                    >
                                        <option v-for="metric in goalMetricOptions" :key="metric.id" :value="metric.id">
                                            {{ metric.label }}
                                        </option>
                                    </select>
                                </label>

                                <label class="flex flex-col gap-2 text-sm text-white/55">
                                    <span>{{ t('analytics.maps.goalDialog.targetPerMonth') }}</span>
                                    <input
                                        v-model.number="goal.target"
                                        type="number"
                                        min="0"
                                        class="h-11 rounded-xl border border-white/10 bg-slate-950 px-3 text-sm text-white outline-none"
                                    />
                                </label>

                                <div class="flex items-end">
                                    <button
                                        type="button"
                                        class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-white/5 px-4 text-sm font-semibold text-white transition hover:bg-white/10 lg:w-auto"
                                        @click="removeGoal(goal.id)"
                                    >
                                        <Trash2 class="mr-2 h-4 w-4" />
                                        {{ t('analytics.maps.goalDialog.remove') }}
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-col gap-3 border-t border-white/5 pt-4 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-sm text-white/45">
                                    {{ t('analytics.maps.goalDialog.availableOptions') }}
                                </p>
                                <div class="flex gap-3">
                                    <button
                                        type="button"
                                        class="inline-flex h-11 items-center justify-center rounded-xl bg-white/5 px-4 text-sm font-semibold text-white transition hover:bg-white/10"
                                        @click="addGoal"
                                    >
                                        <Plus class="mr-2 h-4 w-4" />
                                        {{ t('analytics.maps.actions.addGoal') }}
                                    </button>
                                    <button
                                        type="button"
                                        class="inline-flex h-11 items-center justify-center rounded-xl border border-white/10 bg-white/[0.05] px-4 text-sm font-semibold text-white transition hover:bg-white/[0.09]"
                                        @click="closeGoalEditor"
                                    >
                                        {{ t('analytics.maps.goalDialog.save') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>

        <VisitDetailDialog
            v-model:open="showVisitDialog"
            :visitable="selectedVisitable"
            @view-point="handleViewPointFromVisit"
            @edit-visit="handleEditVisitFromDialog"
        />

        <MyActivityDialog
            v-model:open="showActivityDialog"
            :user-id="selectedSeller?.userId"
            :user-name="selectedSeller?.userName"
            :date-range="dateRange"
            :mode="activityMode"
            :is-external="activityIsExternal"
        />
    </div>
</template>
