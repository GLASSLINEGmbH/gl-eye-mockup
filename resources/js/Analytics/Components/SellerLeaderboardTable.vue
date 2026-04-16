<script setup lang="ts">
import { ref, PropType, computed } from 'vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Button } from '@/shared/components/ui/button';
import { Skeleton } from '@/shared/components/ui/skeleton';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { ArrowUpDown, Globe } from 'lucide-vue-next';
import type { GoalConfig, GoalMetricId, SellerPerformance } from '../Types';
import { formatDate, formatPercentage } from '@/shared/lib/formatters';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    data: {
        type: Array as PropType<SellerPerformance[]>,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
    titleKey: {
        type: String,
        default: 'analytics.maps.leaderboard.title',
    },
    description: {
        type: String,
        default: '',
    },
    hideHeader: {
        type: Boolean,
        default: false,
    },
    goalConfigs: {
        type: Array as PropType<GoalConfig[]>,
        default: () => [],
    },
    goalGroup: {
        type: String as PropType<'internal' | 'external'>,
        default: 'internal',
    },
});

const emit = defineEmits(['seller-click', 'view-global']);
const { t } = useI18n();

const sortKey = ref<keyof SellerPerformance>('totalVisits');
const sortOrder = ref<'asc' | 'desc'>('desc');

const sortedData = computed(() => {
    return [...props.data].sort((a, b) => {
        const key = sortKey.value;
        const aVal = a[key] ?? '';
        const bVal = b[key] ?? '';

        if (typeof aVal === 'number' && typeof bVal === 'number') {
            return sortOrder.value === 'asc' ? aVal - bVal : bVal - aVal;
        }

        const aString = String(aVal);
        const bString = String(bVal);

        return sortOrder.value === 'asc' 
            ? aString.localeCompare(bString) 
            : bString.localeCompare(aString);
    });
});

const sort = (key: keyof SellerPerformance) => {
    if (sortKey.value === key) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortKey.value = key;
        sortOrder.value = 'desc';
    }
};

const handleRowClick = (seller: SellerPerformance) => {
    emit('seller-click', seller);
};

const avgVisits = computed(() => {
    if (!props.data.length) return 0;
    return props.data.reduce((sum, seller) => sum + seller.totalVisits, 0) / props.data.length;
});

const avgConversion = computed(() => {
    if (!props.data.length) return 0;
    return props.data.reduce((sum, seller) => sum + seller.conversionRate, 0) / props.data.length;
});

const totalLeadVisits = computed(() => props.data.reduce((sum, seller) => sum + seller.leadVisits, 0));
const totalOnlineMeetings = computed(() => props.data.reduce((sum, seller) => sum + seller.onlineMeetings, 0));
const activeGoals = computed(() => props.goalConfigs.filter((goal) => goal.target > 0));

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

const getGoalMetricLabel = (metricId: GoalMetricId) => {
    const keyMap: Record<GoalMetricId, string> = {
        totalVisits: 'analytics.maps.goalOptions.totalInteractions.label',
        customerVisits: 'analytics.maps.goalOptions.customerContacts.label',
        leadVisits: 'analytics.maps.goalOptions.leadContacts.label',
        protocolsCompleted: 'analytics.maps.goalOptions.protocols.label',
        boxesDistributed: 'analytics.maps.goalOptions.boxes.label',
        on_site_visit: 'analytics.maps.goalOptions.onSiteVisit.label',
        telephone: 'analytics.maps.goalOptions.telephone.label',
        email: 'analytics.maps.goalOptions.email.label',
        online_meeting: 'analytics.maps.goalOptions.onlineMeeting.label',
        other: 'analytics.maps.goalOptions.other.label',
    };

    return t(keyMap[metricId]);
};
</script>

<template>
    <div
        class="glass-card group relative h-full flex flex-col">
        
        <div class="p-6 flex flex-col h-full z-10">
            <div v-if="!hideHeader" class="flex items-center justify-between mb-6">
                <div class="space-y-1">
                    <h3 class="text-xl font-black kpi-value-gradient tracking-tight">
                        {{ $t(titleKey) }}
                    </h3>
                    <p v-if="description" class="text-xs font-medium text-white/40 italic">
                        {{ description }}
                    </p>
                </div>
                <Button 
                    variant="ghost" 
                    size="icon" 
                    class="h-10 w-10 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10" 
                    :title="t('analytics.maps.leaderboard.viewGlobalActivity')" 
                    @click="$emit('view-global')"
                >
                    <Globe class="h-5 w-5 text-white/60" />
                </Button>
            </div>
            <div v-if="!loading" class="mb-5 grid grid-cols-4 gap-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">{{ t('analytics.maps.leaderboard.avgVisits') }}</p>
                    <p class="mt-1 text-lg font-black text-white">{{ avgVisits.toFixed(1) }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">{{ t('analytics.maps.leaderboard.avgConversion') }}</p>
                    <p class="mt-1 text-lg font-black text-white">{{ formatPercentage(avgConversion) }}%</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">{{ t('analytics.maps.leaderboard.leadVisits') }}</p>
                    <p class="mt-1 text-lg font-black text-white">{{ totalLeadVisits }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">{{ t('analytics.maps.leaderboard.onlineMeetings') }}</p>
                    <p class="mt-1 text-lg font-black text-white">{{ totalOnlineMeetings }}</p>
                </div>
            </div>
            <div v-if="activeGoals.length" class="mb-4 rounded-2xl border border-white/8 bg-white/[0.03] px-4 py-3 text-sm text-white/70">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-semibold text-white">{{ t('analytics.maps.leaderboard.goalProgress') }}</span>
                    <span
                        v-for="goal in activeGoals"
                        :key="goal.id"
                        class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-white/80"
                    >
                        <span>{{ getGoalMetricLabel(goal.metricId) }}</span>
                        <span class="text-white/50">{{ goal.target }}</span>
                    </span>
                </div>
            </div>
            <div v-if="loading" class="space-y-4">
                <Skeleton v-for="i in 5" :key="i" class="h-16 w-full rounded-2xl bg-white/5" />
            </div>
            <ScrollArea v-else class="max-h-[620px] rounded-2xl border border-white/5 bg-white/5 pr-4">
                <Table>
                    <TableHeader>
                        <TableRow class="border-b border-white/10 hover:bg-transparent">
                            <TableHead class="w-[60px] text-white/40 font-bold uppercase tracking-widest text-[10px]">#</TableHead>
                            <TableHead>
                                <Button variant="ghost" size="sm" @click="sort('userName')"
                                    class="p-0 h-auto hover:bg-transparent text-white/40 font-bold uppercase tracking-widest text-[10px]">
                                    {{ $t('analytics.maps.leaderboard.seller') }}
                                    <ArrowUpDown class="ml-1 h-3 w-3" />
                                </Button>
                            </TableHead>
                            <TableHead class="text-right">
                                <Button variant="ghost" size="sm" @click="sort('totalVisits')"
                                    class="p-0 h-auto hover:bg-transparent text-white/40 font-bold uppercase tracking-widest text-[10px]">
                                    {{ $t('analytics.maps.leaderboard.visits') }}
                                    <ArrowUpDown class="ml-1 h-3 w-3" />
                                </Button>
                            </TableHead>
                            <TableHead class="text-right text-white/40 font-bold uppercase tracking-widest text-[10px]">{{ t('analytics.maps.leaderboard.customersShort') }}</TableHead>
                            <TableHead class="text-right text-white/40 font-bold uppercase tracking-widest text-[10px]">{{ t('analytics.maps.leaderboard.leadsShort') }}</TableHead>
                            <TableHead class="text-right text-white/40 font-bold uppercase tracking-widest text-[10px]">{{ t('analytics.maps.leaderboard.onlineShort') }}</TableHead>
                            <TableHead class="text-right text-white/40 font-bold uppercase tracking-widest text-[10px]">{{ t('analytics.maps.leaderboard.coverageShort') }}</TableHead>
                            <TableHead class="text-right text-white/40 font-bold uppercase tracking-widest text-[10px]">{{ t('analytics.maps.leaderboard.protocolShort') }}</TableHead>
                            <TableHead class="text-right text-white/40 font-bold uppercase tracking-widest text-[10px]">{{ t('analytics.maps.leaderboard.goalShort') }}</TableHead>
                            <TableHead class="text-right">
                                <Button variant="ghost" size="sm" @click="sort('conversionRate')"
                                    class="p-0 h-auto hover:bg-transparent text-white/40 font-bold uppercase tracking-widest text-[10px]">
                                    CR
                                    <ArrowUpDown class="ml-1 h-3 w-3" />
                                </Button>
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="(seller, index) in sortedData" :key="seller.userId"
                            class="group/row cursor-pointer border-b border-white/5 hover:bg-white/5 transition-all duration-300"
                            @click="handleRowClick(seller)">
                            <TableCell class="font-bold text-white/40 group-hover/row:text-white transition-colors">
                                {{ index + 1 }}
                            </TableCell>
                            <TableCell>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-[10px] font-black transition-transform group-hover/row:scale-110">
                                        {{ seller.userName.split(' ').map(n => n[0]).join('') }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-white transition-colors group-hover/row:text-white/75">{{ seller.userName }}</span>
                                        <span class="text-[10px] text-white/40 uppercase tracking-tighter">{{ formatDate(seller.lastVisitDate) }}</span>
                                    </div>
                                </div>
                            </TableCell>
                            <TableCell class="text-right font-black text-white transition-colors group-hover/row:text-white/75">
                                {{ seller.totalVisits }}
                            </TableCell>
                            <TableCell class="text-right text-xs font-bold text-white/70">
                                {{ seller.customerVisits }}
                            </TableCell>
                            <TableCell class="text-right text-xs font-bold text-white/70">
                                {{ seller.leadVisits }}
                            </TableCell>
                            <TableCell class="text-right text-xs font-bold text-white/70">
                                {{ seller.onlineMeetings }}
                            </TableCell>
                            <TableCell class="text-right">
                                <span class="text-xs font-bold text-white/60 bg-white/5 px-2 py-0.5 rounded-lg border border-white/10">
                                    {{ formatPercentage(seller.territoryCoverage) }}%
                                </span>
                            </TableCell>
                            <TableCell class="text-right">
                                <span class="text-xs font-bold text-white/60 bg-white/5 px-2 py-0.5 rounded-lg border border-white/10">
                                    {{ formatPercentage(seller.noteCompletionRate) }}%
                                </span>
                            </TableCell>
                            <TableCell class="text-right">
                                <div v-if="activeGoals.length" class="flex flex-wrap justify-end gap-1.5">
                                    <div
                                        v-for="goal in activeGoals"
                                        :key="goal.id"
                                        class="min-w-[84px] rounded-lg border border-white/10 bg-white/5 px-2 py-1 text-left"
                                    >
                                        <div class="truncate text-[9px] font-bold uppercase tracking-widest text-white/35">
                                            {{ getGoalMetricLabel(goal.metricId) }}
                                        </div>
                                        <div class="mt-0.5 text-sm font-black text-white/80">
                                            {{ getSellerMetricValue(seller, goal.metricId) }} <span class="text-white/35">/ {{ goal.target }}</span>
                                        </div>
                                    </div>
                                </div>
                                <span v-else class="text-xs text-white/30">-</span>
                            </TableCell>
                            <TableCell class="text-right">
                                <span :class="['text-xs font-black px-2 py-0.5 rounded-lg', seller.conversionRate >= 10 ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-white/5 text-white/60 border border-white/10']">
                                    {{ formatPercentage(seller.conversionRate) }}%
                                </span>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
                <div class="h-6"></div>
            </ScrollArea>
        </div>
    </div>
</template>
