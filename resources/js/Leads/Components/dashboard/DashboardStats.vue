<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import type { LeadStats } from '@/Leads/Types/Lead';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import {
    Clock,
    TrendingUp,
    AlertCircle,
    CheckCircle2,
    XCircle,
    Users,
} from 'lucide-vue-next';
import { formatPercentage } from '@/shared/lib/formatters';

const { t } = useI18n();

interface Props {
    stats: LeadStats;
}

const props = defineProps<Props>();

const conversionRate = computed(() => {
    if (props.stats.total === 0) return '0.0';
    return formatPercentage((props.stats.konvertiert / props.stats.total) * 100);
});

const existingCustomersPercent = computed(() => {
    if (props.stats.total === 0) return '0.0';
    return formatPercentage(((props.stats.existing_customers || 0) / props.stats.total) * 100);
});
</script>

<template>
    <div class="space-y-8">
        <!-- Status Stats Cards -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-6">
            <Card v-for="(stat, key) in {
                neu: { label: t('leads.stats.new', 'Neu'), value: (stats as any)?.neu ?? stats.new ?? 0, icon: Clock, color: 'text-blue-600 dark:text-blue-500', glow: 'bg-blue-500' },
                in_bearbeitung: { label: t('leads.stats.in_progress', 'In Bearbeitung'), value: stats.in_bearbeitung, icon: TrendingUp, color: 'text-purple-600 dark:text-purple-500', glow: 'bg-purple-500' },
                interesse: { label: t('leads.stats.interested', 'Interesse'), value: stats.interesse, icon: AlertCircle, color: 'text-orange-600 dark:text-orange-500', glow: 'bg-orange-500' },
                konvertiert: { label: t('leads.stats.converted', 'Konvertiert'), value: stats.konvertiert, icon: CheckCircle2, color: 'text-green-600 dark:text-green-500', glow: 'bg-green-500' },
                kein_interesse: { label: t('leads.stats.no_interest', 'Kein Interesse'), value: stats.kein_interesse, icon: XCircle, color: 'text-muted-foreground', glow: 'bg-zinc-500' },
                gesamt: { label: t('leads.stats.total', 'Gesamt'), value: stats.total, icon: Users, color: 'text-muted-foreground', glow: 'bg-blue-500' }
            }" :key="key"
                class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-blue-500/30 dark:hover:border-blue-500/30 hover:shadow-2xl hover:shadow-blue-500/10 rounded-3xl overflow-hidden">
                
                <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                    <div class="absolute -top-12 -right-12 h-24 w-24 rounded-full bg-blue-500/5 blur-2xl transition-all duration-700 group-hover:bg-blue-500/15 group-hover:scale-125"></div>
                </div>

                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                        {{ stat.label }}
                    </CardTitle>
                    <component :is="stat.icon" :class="['h-4 w-4', stat.color]" />
                </CardHeader>
                <CardContent class="relative z-10">
                    <div class="text-2xl font-bold text-foreground">{{ stat.value }}</div>
                    <p v-if="key === 'gesamt'" class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground mt-1">
                        {{ t('leads.stats.conversion', { value: conversionRate }, '{value} Conversion') }}
                    </p>
                </CardContent>
            </Card>
        </div>

        <!-- Priority Stats & Customer Stats -->
        <div class="grid gap-6 md:grid-cols-5">
            <!-- Very High -->
            <Card class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-red-500/30 hover:shadow-2xl hover:shadow-red-500/10 rounded-3xl overflow-hidden">
                <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                    <div class="absolute -top-12 -right-12 h-44 w-44 rounded-full bg-red-500/5 blur-3xl transition-all duration-700 group-hover:bg-red-500/15 group-hover:scale-125"></div>
                </div>
                <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                    <AlertCircle class="h-12 w-12 text-red-600 dark:text-red-500" />
                </div>
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-red-600 dark:text-red-400">
                        {{ t('leads.stats.very_high_priority', 'Sehr hohe Priorität') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="relative z-10">
                    <div class="text-3xl font-extrabold text-foreground">{{ (stats as any)?.very_high_priority ?? 0 }}</div>
                </CardContent>
            </Card>

            <!-- High -->
            <Card class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-orange-500/30 hover:shadow-2xl hover:shadow-orange-500/10 rounded-3xl overflow-hidden">
                <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                    <div class="absolute -top-12 -right-12 h-44 w-44 rounded-full bg-orange-500/5 blur-3xl transition-all duration-700 group-hover:bg-orange-500/15 group-hover:scale-125"></div>
                </div>
                <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                    <TrendingUp class="h-12 w-12 text-orange-500 dark:text-orange-400" />
                </div>
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-orange-600 dark:text-orange-400">
                        {{ t('leads.stats.high_priority', 'Hohe Priorität') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="relative z-10">
                    <div class="text-3xl font-extrabold text-foreground">{{ (stats as any)?.high_priority ?? 0 }}</div>
                </CardContent>
            </Card>

            <!-- Medium -->
            <Card class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-yellow-500/30 hover:shadow-2xl hover:shadow-yellow-500/10 rounded-3xl overflow-hidden">
                <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                    <div class="absolute -top-12 -right-12 h-44 w-44 rounded-full bg-yellow-500/5 blur-3xl transition-all duration-700 group-hover:bg-yellow-500/15 group-hover:scale-125"></div>
                </div>
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-yellow-600 dark:text-yellow-500">
                        {{ t('leads.stats.medium_priority', 'Mittlere Priorität') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="relative z-10">
                    <div class="text-3xl font-extrabold text-foreground">{{ (stats as any)?.medium_priority ?? 0 }}</div>
                </CardContent>
            </Card>

            <!-- Low -->
            <Card class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-zinc-500/30 hover:shadow-2xl hover:shadow-zinc-500/10 rounded-3xl overflow-hidden">
                <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                    <div class="absolute -top-12 -right-12 h-44 w-44 rounded-full bg-zinc-500/5 blur-3xl transition-all duration-700 group-hover:bg-zinc-500/15 group-hover:scale-125"></div>
                </div>
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                        {{ t('leads.stats.low_priority', 'Niedrige Priorität') }}
                    </CardTitle>
                </CardHeader>
                <CardContent class="relative z-10">
                    <div class="text-3xl font-extrabold text-muted-foreground">{{ (stats as any)?.low_priority ?? 0 }}</div>
                </CardContent>
            </Card>

            <!-- Existing Customers -->
            <Card class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-green-500/30 hover:shadow-2xl hover:shadow-green-500/10 rounded-3xl overflow-hidden">
                 <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                    <div class="absolute -top-12 -right-12 h-44 w-44 rounded-full bg-green-500/5 blur-3xl transition-all duration-700 group-hover:bg-green-500/15 group-hover:scale-125"></div>
                </div>
                <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                    <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-green-700 dark:text-green-400">
                        {{ t('leads.stats.existing_customers', 'Bestehende Kunden') }}
                    </CardTitle>
                    <CheckCircle2 class="h-4 w-4 text-green-600 dark:text-green-400" />
                </CardHeader>
                <CardContent class="relative z-10">
                    <div class="text-3xl font-extrabold text-foreground">{{ stats.existing_customers || 0 }}</div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-green-700/70 dark:text-green-400/70 mt-1">
                        {{ t('leads.stats.percent_of_leads', { percent: existingCustomersPercent }, '{percent} der Leads') }}
                    </p>
                </CardContent>
            </Card>
        </div>

        <!-- Lead Overview Card -->
        <Card class="group relative transition-all duration-500 border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm rounded-3xl overflow-hidden hover:shadow-lg">
            <CardHeader class="border-b border-zinc-200/50 dark:border-white/5 pb-4">
                <CardTitle class="text-sm font-bold uppercase tracking-widest text-foreground">{{ t('leads.stats.overview_title', 'Lead Übersicht') }}</CardTitle>
            </CardHeader>
            <CardContent class="pt-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-muted/50 border border-zinc-200/50 dark:border-white/5">
                        <span class="text-xs font-bold uppercase tracking-wider text-muted-foreground">{{ t('leads.stats.blocked_leads', 'Blockierte Leads') }}</span>
                        <span class="text-sm font-bold text-foreground">{{ (stats as any)?.blocked ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-muted/50 border border-zinc-200/50 dark:border-white/5">
                        <span class="text-xs font-bold uppercase tracking-wider text-muted-foreground">{{ t('leads.stats.conversion_rate', 'Conversion Rate') }}</span>
                        <span class="text-sm font-bold text-green-600 dark:text-green-400">{{ conversionRate }}</span>
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
