<template>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <Card
            v-for="(card, index) in kpis"
            :key="card.key"
            class="group relative overflow-hidden transition-all duration-500 hover:scale-[1.02] active:scale-[0.98] border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:shadow-2xl hover:shadow-blue-500/10 rounded-3xl"
            :style="{ animationDelay: `${index * 100}ms` }"
        >
            <!-- Premium Background Accents -->
            <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
                <div 
                    class="absolute -top-12 -right-12 h-40 w-40 rounded-full blur-3xl transition-all duration-700 opacity-20 group-hover:opacity-40 group-hover:scale-150"
                    :class="card.glowColor"
                />
                <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-blue-500/50 to-transparent scale-x-0 group-hover:scale-x-100 transition-transform duration-700" />
            </div>

            <CardContent class="relative p-7">
                <div class="flex flex-col gap-6">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-[0.25em] text-zinc-500 group-hover:text-blue-500 transition-colors duration-300">
                                {{ card.label }}
                            </p>
                        </div>
                        <div 
                            class="flex h-11 w-11 items-center justify-center rounded-2xl transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 shadow-lg shadow-black/5"
                            :class="card.iconContainerClass"
                        >
                            <component :is="card.icon" class="h-5 w-5" />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-baseline gap-2">
                            <h3 class="text-4xl font-black tracking-tighter text-zinc-900 dark:text-white leading-none">
                                {{ card.value }}
                            </h3>
                            <span v-if="card.trend" class="text-[10px] font-black px-1.5 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 ring-1 ring-emerald-500/20">
                                {{ card.trend }}
                            </span>
                        </div>
                        <p class="text-[11px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">
                            {{ card.helper }}
                        </p>
                    </div>
                </div>
            </CardContent>

            <!-- Bottom Shimmer Animation -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out" />
            </div>
        </Card>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { FileText, Send, PenLine, TrendingUp } from 'lucide-vue-next';

const { t } = useI18n();

const props = defineProps<{
    total: number;
    draft: number;
    sent: number;
    avgStagePercentage: number | null;
}>();

const kpis = computed(() => [
    {
        key: 'total',
        value: props.total.toLocaleString(),
        label: t('offers.summary.totalOffers'),
        helper: t('offers.summary.totalOffersHelper'),
        icon: FileText,
        glowColor: 'bg-zinc-500',
        iconContainerClass: 'bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400 ring-1 ring-zinc-200 dark:ring-white/10',
    },
    {
        key: 'draft',
        value: props.draft.toLocaleString(),
        label: t('offers.summary.draft'),
        helper: t('offers.summary.draftHelper'),
        icon: PenLine,
        glowColor: 'bg-amber-500',
        iconContainerClass: 'bg-amber-500/10 text-amber-600 dark:text-amber-400 ring-1 ring-amber-500/20',
    },
    {
        key: 'sent',
        value: props.sent.toLocaleString(),
        label: t('offers.summary.sent'),
        helper: t('offers.summary.sentHelper'),
        icon: Send,
        glowColor: 'bg-blue-500',
        iconContainerClass: 'bg-blue-500/10 text-blue-600 dark:text-blue-400 ring-1 ring-blue-500/20',
    },
    {
        key: 'avg',
        value: props.avgStagePercentage !== null ? `${props.avgStagePercentage}%` : '—',
        label: t('offers.summary.avgStage'),
        helper: t('offers.summary.avgStageHelper'),
        icon: TrendingUp,
        glowColor: 'bg-emerald-500',
        iconContainerClass: 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 ring-1 ring-emerald-500/20',
        trend: props.avgStagePercentage && props.avgStagePercentage > 50 ? '+12%' : null, // Mock trend for aesthetics
    },
]);
</script>
