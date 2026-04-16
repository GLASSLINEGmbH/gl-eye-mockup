<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import type { LeadStats } from '@/Leads/Types/Lead';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Clock, TrendingUp, FileText, Users } from 'lucide-vue-next';

interface ImportStats {
    today: number;
    this_week: number;
    this_month: number;
    total: number;
}

interface Props {
    importStats: ImportStats;
}

const props = defineProps<Props>();
const { t } = useI18n();
</script>

<template>
    <div class="grid gap-6 md:grid-cols-4">
        <Card v-for="(stat, key) in {
            today: { label: t('leads.dashboard.import_stats.today', 'Heute importiert'), value: importStats.today, icon: Clock, color: 'text-orange-600 dark:text-orange-400', glow: 'bg-orange-500' },
            this_week: { label: t('leads.dashboard.import_stats.this_week', 'Diese Woche'), value: importStats.this_week, icon: TrendingUp, color: 'text-purple-600 dark:text-purple-400', glow: 'bg-purple-500' },
            this_month: { label: t('leads.dashboard.import_stats.this_month', 'Dieser Monat'), value: importStats.this_month, icon: FileText, color: 'text-blue-600 dark:text-blue-400', glow: 'bg-blue-500' },
            total: { label: t('leads.dashboard.import_stats.total', 'Gesamt importiert'), value: importStats.total, icon: Users, color: 'text-green-600 dark:text-green-400', glow: 'bg-green-500' }
        }" :key="key"
            class="group relative transition-all duration-500 hover:scale-[1.03] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:shadow-2xl rounded-3xl overflow-hidden"
            :class="`hover:border-${stat.glow.replace('bg-', '')}/30 hover:shadow-${stat.glow.replace('bg-', '')}/10`"
        >
            <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                <div class="absolute -top-12 -right-12 h-24 w-24 rounded-full blur-2xl transition-all duration-700 group-hover:scale-125 opacity-10 group-hover:opacity-20" :class="stat.glow"></div>
            </div>

            <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2 relative z-10">
                <CardTitle class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground group-hover:text-foreground transition-colors">
                    {{ stat.label }}
                </CardTitle>
                <component :is="stat.icon" :class="['h-4 w-4 transition-colors', stat.color]" />
            </CardHeader>
            <CardContent class="relative z-10">
                <div class="text-2xl font-bold text-foreground">{{ stat.value }}</div>
            </CardContent>
        </Card>
    </div>
</template>
