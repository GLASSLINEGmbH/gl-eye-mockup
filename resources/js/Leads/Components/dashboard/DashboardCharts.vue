<script setup lang="ts">
import { ref, watch, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { RefreshCw } from 'lucide-vue-next';
import StatusTrendChart from './charts/StatusTrendChart.vue';
import BarChart from './charts/BarChart.vue';
import PieChart from './charts/PieChart.vue';
import apiClient from '@/shared/lib/apiClient';

interface ChartData {
    status_trend?: {
        labels: string[];
        datasets: Array<{ label: string; data: number[] }>;
    };
    growth?: {
        labels: string[];
        data: number[];
    };
    status_distribution?: Array<{ label: string; value: number }>;
    priority_distribution?: Array<{ label: string; value: number }>;
    leads_per_region?: {
        labels: string[];
        data: number[];
    };
    top_sources?: {
        labels: string[];
        data: number[];
    };
    channel_mix?: {
        labels: string[];
        data: number[];
    };
    leads_over_time?: {
        labels: string[];
        data: number[];
    };
}

const { t } = useI18n();
const chartPeriod = ref<'7d' | '30d' | '90d'>('30d');
const chartData = ref<ChartData | null>(null);
const isLoadingCharts = ref(false);

const loadChartData = async () => {
    isLoadingCharts.value = true;
    try {
        // Mock Data for now until API is ready
        setTimeout(() => {
            chartData.value = {
                status_trend: { labels: ['Mo', 'Di', 'Mi', 'Do', 'Fr'], datasets: [{ label: t('leads.dashboard.charts.new_leads', 'Neue Leads'), data: [5, 8, 12, 7, 10] }] },
                growth: { labels: ['W1', 'W2', 'W3', 'W4'], data: [20, 45, 80, 110] },
                status_distribution: [
                    { label: t('leads.status.new', 'Neu'), value: 30 },
                    { label: t('leads.status.in_progress', 'In Bearbeitung'), value: 45 },
                    { label: t('leads.status.converted', 'Abgeschlossen'), value: 25 }
                ],
                priority_distribution: [
                    { label: t('leads.priority.high', 'Hoch'), value: 15 },
                    { label: t('leads.priority.medium', 'Mittel'), value: 50 },
                    { label: t('leads.priority.low', 'Niedrig'), value: 35 }
                ],
                leads_per_region: { labels: ['Nord', 'Süd', 'West', 'Ost'], data: [120, 90, 80, 60] },
                top_sources: { labels: ['SalesViewer', 'Website', 'Messe'], data: [150, 100, 50] },
                channel_mix: { labels: ['Online', 'Offline', 'Partner'], data: [70, 20, 10] },
                leads_over_time: { labels: ['Juli', 'Aug', 'Sept', 'Okt'], data: [40, 55, 60, 80] },
            };
            isLoadingCharts.value = false;
        }, 500);
    } catch (error) {
        console.error('Failed to load chart data:', error);
        isLoadingCharts.value = false;
    }
};

// Computed property for channel mix data to avoid null check issues in template
const channelMixPieData = computed(() => {
    const mix = chartData.value?.channel_mix;
    if (!mix) return [];
    return mix.labels.map((label, index) => ({
        label,
        value: mix.data[index],
    }));
});

watch(chartPeriod, () => {
    loadChartData();
});

onMounted(() => {
    loadChartData();
});
</script>

<template>
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-foreground tracking-tight">{{ t('leads.dashboard.charts.title', 'Analysen & Charts') }}</h2>
                <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider mt-1">{{ t('leads.dashboard.charts.subtitle', 'Detaillierte Visualisierungen Ihrer Lead-Daten') }}</p>
            </div>
            <div class="flex gap-2">
                <Button variant="outline" size="sm"
                    :class="['font-bold transition-all text-xs h-8 px-4 shadow-sm hover:scale-105 active:scale-95', chartPeriod === '7d' ? 'bg-background text-foreground ring-2 ring-primary border-transparent' : 'bg-muted text-muted-foreground hover:text-foreground']"
                    @click="chartPeriod = '7d'">
                    {{ t('leads.dashboard.charts.days_7', '7 Tage') }}
                </Button>
                <Button variant="outline" size="sm"
                    :class="['font-bold transition-all text-xs h-8 px-4 shadow-sm hover:scale-105 active:scale-95', chartPeriod === '30d' ? 'bg-background text-foreground ring-2 ring-primary border-transparent' : 'bg-muted text-muted-foreground hover:text-foreground']"
                    @click="chartPeriod = '30d'">
                    {{ t('leads.dashboard.charts.days_30', '30 Tage') }}
                </Button>
                <Button variant="outline" size="sm"
                    :class="['font-bold transition-all text-xs h-8 px-4 shadow-sm hover:scale-105 active:scale-95', chartPeriod === '90d' ? 'bg-background text-foreground ring-2 ring-primary border-transparent' : 'bg-muted text-muted-foreground hover:text-foreground']"
                    @click="chartPeriod = '90d'">
                    {{ t('leads.dashboard.charts.days_90', '90 Tage') }}
                </Button>
            </div>
        </div>

        <!-- Status Trend & Growth -->
        <div class="grid gap-6 md:grid-cols-2">
            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                        {{ t('leads.dashboard.charts.status_trend', 'Status-Trend') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.status_trend" class="h-64">
                        <StatusTrendChart :data="chartData.status_trend" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>

            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.dashboard.charts.growth', 'Wachstum (kumulativ)') }}</CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.growth" class="h-64">
                        <StatusTrendChart :data="{
                            labels: chartData.growth.labels,
                            datasets: [{
                                label: t('leads.dashboard.charts.total_leads', 'Gesamt Leads'),
                                data: chartData.growth.data,
                            }],
                        }" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Distribution Charts -->
        <div class="grid gap-6 md:grid-cols-2">
            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                        {{ t('leads.dashboard.charts.status_distribution', 'Status-Verteilung') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.status_distribution" class="h-64">
                        <PieChart :data="chartData.status_distribution" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>

            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                        {{ t('leads.dashboard.charts.priority_distribution', 'Prioritäts-Verteilung') }}</CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.priority_distribution" class="h-64">
                        <PieChart :data="chartData.priority_distribution"
                            :colors="['rgba(153, 27, 27, 0.8)', 'rgba(239, 68, 68, 0.8)', 'rgba(251, 191, 36, 0.8)', 'rgba(34, 197, 94, 0.8)']" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Leads per Region & Top Sources -->
        <div class="grid gap-6 md:grid-cols-2">
            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.dashboard.charts.top_regions', 'Top Regionen') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.leads_per_region" class="h-64">
                        <BarChart :data="chartData.leads_per_region" :label="t('leads.dashboard.charts.total_leads', 'Leads')" color="rgba(59, 130, 246, 0.8)" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>

            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.dashboard.charts.top_sources', 'Top Quellen') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.top_sources" class="h-64">
                        <BarChart :data="chartData.top_sources" :label="t('leads.dashboard.charts.total_leads', 'Leads')" color="rgba(168, 85, 247, 0.8)" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Channel Mix & Leads over Time -->
        <div class="grid gap-6 md:grid-cols-2">
            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.dashboard.charts.channel_mix', 'Kanal-Mix') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="channelMixPieData.length > 0" class="h-64">
                        <PieChart :data="channelMixPieData" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>

            <Card
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm">
                <CardHeader class="border-b border-border pb-4">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ t('leads.dashboard.charts.leads_over_time', 'Leads über Zeit (täglich)') }}</CardTitle>
                </CardHeader>
                <CardContent class="pt-6">
                    <div v-if="isLoadingCharts" class="h-64 flex items-center justify-center">
                        <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
                    </div>
                    <div v-else-if="chartData?.leads_over_time" class="h-64">
                        <StatusTrendChart :data="{
                            labels: chartData.leads_over_time.labels,
                            datasets: [{
                                label: t('leads.dashboard.charts.new_leads', 'Neue Leads'),
                                data: chartData.leads_over_time.data,
                            }],
                        }" />
                    </div>
                    <div v-else
                        class="h-64 flex items-center justify-center text-muted-foreground text-xs font-medium uppercase tracking-wider">
                        {{ t('leads.dashboard.charts.no_data', 'Keine Daten verfügbar') }}
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
