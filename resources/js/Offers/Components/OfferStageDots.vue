<template>
    <div class="flex items-center gap-3 min-w-0 group/stepper">
        <!-- 7 stage dots -->
        <div class="flex items-center gap-1 shrink-0 px-2 py-1.5 rounded-full bg-zinc-100/50 dark:bg-zinc-800/30 border border-zinc-200/50 dark:border-white/5 shadow-inner">
            <template v-for="i in 7" :key="i">
                <div
                    :class="[
                        'rounded-full transition-all duration-500 ease-out',
                        i <= filledCount
                            ? [stageColorClass, 'shadow-[0_0_10px_-2px_rgba(59,130,246,0.3)]']
                            : 'bg-zinc-300 dark:bg-zinc-700',
                        i === filledCount
                            ? 'w-2.5 h-2.5 ring-2 ring-white/20 dark:ring-blue-500/20 scale-125'
                            : 'w-1.5 h-1.5'
                    ]"
                />
            </template>
        </div>

        <!-- Percentage & Label Group -->
        <div class="flex items-baseline gap-2 overflow-hidden">
            <span v-if="percentage !== null" class="text-xs font-black tabular-nums shrink-0 text-zinc-900 dark:text-white">
                {{ percentage }}%
            </span>
            
            <span
                v-if="label"
                class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 dark:text-zinc-500 truncate transition-colors group-hover/stepper:text-blue-500"
                :title="label"
            >
                {{ label }}
            </span>
            <span v-else class="text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-600 italic shrink-0">
                {{ t('offers.labels.notSet') }}
            </span>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps<{
    salesStage: string | null;
    salesStagePercentage: number | null;
    salesStageSortOrder: number | null;
    salesStageLabel: string | null;
    salesStageColor: string | null;
}>();

const filledCount = computed(() => props.salesStageSortOrder ?? 0);
const percentage = computed(() => props.salesStagePercentage);
const label = computed(() => props.salesStageLabel);

const COLOR_MAP: Record<string, string> = {
    slate:  'bg-slate-400',
    zinc:   'bg-zinc-400',
    amber:  'bg-amber-500',
    orange: 'bg-orange-500',
    blue:   'bg-blue-500',
    violet: 'bg-violet-500',
    green:  'bg-green-500',
};

const stageColorClass = computed(() =>
    props.salesStageColor
        ? (COLOR_MAP[props.salesStageColor] ?? 'bg-blue-500')
        : 'bg-blue-500'
);
</script>
