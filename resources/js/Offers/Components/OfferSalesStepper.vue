<template>
    <div
        class="relative rounded-3xl bg-white/50 dark:bg-zinc-900/50 border border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm px-8 py-6"
    >
        <!-- Step track -->
        <div class="relative flex items-start justify-between">
            <!-- Background connecting line -->
            <div
                class="absolute top-4 left-0 right-0 h-px bg-zinc-200/60 dark:bg-white/8"
                style="z-index: 0"
            />

            <!-- Filled progress line -->
            <div
                class="absolute top-4 left-0 h-px bg-blue-500/50 transition-all duration-500"
                :style="{ width: progressLineWidth, zIndex: 1 }"
            />

            <!-- Stage dots -->
            <div
                v-for="(stage, index) in SALES_STAGES"
                :key="stage.value"
                class="relative flex flex-col items-center gap-3"
                :style="{ zIndex: 2, flex: '1' }"
            >
                <!-- Dot button with Tooltip -->
                <TooltipProvider :delay-duration="200">
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <button
                                :class="[
                                    'relative flex items-center justify-center rounded-full border-2 transition-all duration-300',
                                    isCurrentStage(stage) ? 'w-10 h-10 shadow-lg ring-4 ring-offset-2 ring-offset-white dark:ring-offset-zinc-900 border-transparent' : 'w-9 h-9',
                                    isPastStage(stage) ? 'border-transparent' : 'bg-zinc-50 dark:bg-zinc-900/50',
                                    isCurrentStage(stage) ? dotColorClasses[stage.color].ring : '',
                                    stageButtonClass(stage),
                                    props.isEditable && !isPastStage(stage) && !isCurrentStage(stage) ? 'cursor-pointer hover:scale-110 hover:border-blue-500/50' : 'cursor-default',
                                    loadingStage === stage.value ? 'opacity-60' : '',
                                ]"
                                :disabled="!props.isEditable || isCurrentStage(stage) || isPastStage(stage) || loadingStage !== null"
                                @click="handleStageClick(stage)"
                            >
                                <!-- Past stage: check icon -->
                                <Check v-if="isPastStage(stage)" class="w-4 h-4 text-white" />
                                <!-- Loading spinner on current clicked stage -->
                                <Loader2 v-else-if="loadingStage === stage.value" class="w-4 h-4 animate-spin" :class="dotColorClasses[stage.color].text" />
                                <!-- Stage number for future -->
                                <span v-else class="text-[11px] font-bold tabular-nums" :class="isCurrentStage(stage) ? 'text-white' : 'text-zinc-500 dark:text-zinc-400'">
                                    {{ index + 1 }}
                                </span>
                            </button>
                        </TooltipTrigger>
                        <TooltipContent side="top" class="bg-zinc-900 text-white border-zinc-700 font-bold px-3 py-1.5 rounded-lg shadow-xl">
                            <p class="text-xs">{{ t(`offers.salesStages.${stage.value}`) }}</p>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>

                <!-- Label below dot (always visible label + percentage) -->
                <div class="flex flex-col items-center gap-1 max-w-[100px] text-center mt-3.5">
                    <span
                        class="text-[11px] font-bold leading-tight transition-colors"
                        :class="[
                            isCurrentStage(stage) ? dotColorClasses[stage.color].text : '',
                            isPastStage(stage) ? 'text-zinc-500 dark:text-zinc-400' : '',
                            !isCurrentStage(stage) && !isPastStage(stage) ? 'text-zinc-400 dark:text-zinc-500' : ''
                        ]"
                    >
                        {{ t(`offers.salesStagesShort.${stage.value}`) }}
                    </span>
                    <span
                        class="text-[10px] font-black tabular-nums px-2 py-0.5 rounded-full transition-all border"
                        :class="[
                            isCurrentStage(stage) 
                                ? `${dotColorClasses[stage.color].badge} border-transparent ring-1 ring-white/10 shadow-sm` 
                                : 'bg-zinc-100/80 dark:bg-white/5 text-zinc-500 dark:text-zinc-400 border-zinc-200/50 dark:border-white/10'
                        ]"
                    >
                        {{ stage.percentage }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- "Not set" message when no stage -->
        <div v-if="!props.salesStage" class="mt-3 text-center">
            <span class="text-xs text-muted-foreground italic">
                {{ t('offers.labels.notSet') }}
                <template v-if="props.isEditable"> — {{ t('offers.labels.allStages') }}</template>
            </span>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { toast } from 'vue-sonner';
import { Check, Loader2 } from 'lucide-vue-next';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/shared/components/ui/tooltip';

const { t } = useI18n();

interface Props {
    offerId: number;
    salesStage: string | null;
    isEditable: boolean;
}

const props = defineProps<Props>();

interface SalesStageEntry {
    value: string;
    sortOrder: number;
    percentage: number;
    color: string;
}

const SALES_STAGES: SalesStageEntry[] = [
    { value: 'budget_price_indication',                         sortOrder: 1, percentage: 5,   color: 'slate' },
    { value: 'offer_created_no_sales_context',                  sortOrder: 2, percentage: 20,  color: 'zinc' },
    { value: 'general_contractor_has_order',                    sortOrder: 3, percentage: 40,  color: 'amber' },
    { value: 'executing_company_has_order_no_competition_info', sortOrder: 4, percentage: 50,  color: 'orange' },
    { value: 'executing_company_has_order_in_competition',      sortOrder: 5, percentage: 60,  color: 'blue' },
    { value: 'verbal_order_commitment',                         sortOrder: 6, percentage: 80,  color: 'violet' },
    { value: 'written_order_received',                          sortOrder: 7, percentage: 100, color: 'green' },
];

const dotColorClasses: Record<string, { filled: string; outlined: string; text: string; badge: string; ring: string }> = {
    slate:  { filled: 'bg-slate-400 border-slate-400',   outlined: 'border-slate-300 dark:border-slate-700 bg-transparent',  text: 'text-slate-500',   badge: 'bg-slate-100 text-slate-600 dark:bg-slate-900/40 dark:text-slate-400',   ring: 'ring-slate-400/30' },
    zinc:   { filled: 'bg-zinc-400 border-zinc-400',     outlined: 'border-zinc-300 dark:border-zinc-700 bg-transparent',    text: 'text-zinc-500',    badge: 'bg-zinc-100 text-zinc-600 dark:bg-zinc-900/40 dark:text-zinc-400',       ring: 'ring-zinc-400/30' },
    amber:  { filled: 'bg-amber-500 border-amber-500',   outlined: 'border-amber-300 dark:border-amber-800 bg-transparent',  text: 'text-amber-600',   badge: 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',   ring: 'ring-amber-500/30' },
    orange: { filled: 'bg-orange-500 border-orange-500', outlined: 'border-orange-300 dark:border-orange-800 bg-transparent', text: 'text-orange-600', badge: 'bg-orange-50 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400', ring: 'ring-orange-500/30' },
    blue:   { filled: 'bg-blue-500 border-blue-500',     outlined: 'border-blue-300 dark:border-blue-700 bg-transparent',    text: 'text-blue-600',    badge: 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',       ring: 'ring-blue-500/30' },
    violet: { filled: 'bg-violet-500 border-violet-500', outlined: 'border-violet-300 dark:border-violet-700 bg-transparent', text: 'text-violet-600', badge: 'bg-violet-50 text-violet-700 dark:bg-violet-900/30 dark:text-violet-400', ring: 'ring-violet-500/30' },
    green:  { filled: 'bg-green-500 border-green-500',   outlined: 'border-green-300 dark:border-green-700 bg-transparent',  text: 'text-green-600',  badge: 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400',   ring: 'ring-green-500/30' },
};

const loadingStage = ref<string | null>(null);

const currentSortOrder = computed(() => {
    if (!props.salesStage) return 0;
    return SALES_STAGES.find(s => s.value === props.salesStage)?.sortOrder ?? 0;
});

const isPastStage = (stage: SalesStageEntry) => stage.sortOrder < currentSortOrder.value;
const isCurrentStage = (stage: SalesStageEntry) => stage.value === props.salesStage;

const stageButtonClass = (stage: SalesStageEntry): string => {
    if (isPastStage(stage)) {
        return dotColorClasses[stage.color].filled;
    }
    if (isCurrentStage(stage)) {
        return `${dotColorClasses[stage.color].filled} shadow-${stage.color}-500/30`;
    }
    return dotColorClasses[stage.color].outlined;
};

// Progress line width: goes from left edge of first dot to center of current dot
const progressLineWidth = computed(() => {
    if (currentSortOrder.value === 0) return '0%';
    const segmentWidth = 100 / (SALES_STAGES.length - 1);
    const pct = (currentSortOrder.value - 1) * segmentWidth;
    return `${pct}%`;
});

const handleStageClick = (stage: SalesStageEntry) => {
    if (!props.isEditable) return;
    if (isCurrentStage(stage) || isPastStage(stage)) return;
    if (loadingStage.value !== null) return;

    loadingStage.value = stage.value;

    router.patch(`/offers/${props.offerId}/sales-stage`, { sales_stage: stage.value }, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success(t('offers.messages.salesStageUpdated'));
            router.reload({ only: ['offer'] });
        },
        onError: () => {
            toast.error(t('offers.messages.salesStageUpdateFailed'));
        },
        onFinish: () => {
            loadingStage.value = null;
        },
    });
};
</script>
