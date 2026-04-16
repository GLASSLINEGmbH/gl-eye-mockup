<script setup lang="ts">
import type { TimelineColumn } from '@/Calendar/Composables/useGanttTimeline';
import type { GanttScale } from '@/Calendar/Types/CalendarEvent';

defineProps<{
    columns: TimelineColumn[];
    columnWidth: number;
    scale: GanttScale;
}>();
</script>

<template>
    <div class="flex border-b border-zinc-200 dark:border-white/5 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-sm sticky top-0 z-20">
        <!-- User Column Header (sticky left) -->
        <div class="w-48 shrink-0 flex items-center px-3 py-2 border-r border-zinc-200 dark:border-white/5 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-sm sticky left-0 z-30">
            <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                {{ $t('calendar.person') }}
            </span>
        </div>

        <!-- Timeline Headers -->
        <div class="flex flex-1">
            <div
                v-for="col in columns"
                :key="col.key"
                class="flex-1 flex flex-col items-center justify-center py-2 border-r border-zinc-200/50 dark:border-white/5 last:border-r-0"
                :class="{
                    'bg-amber-50/50 dark:bg-amber-900/20': col.isToday,
                    'bg-zinc-100/50 dark:bg-zinc-800/30': col.isWeekend && !col.isToday
                }"
                :style="{ minWidth: columnWidth + 'px' }"
            >
                <span
                    class="text-xs font-medium"
                    :class="col.isToday ? 'text-amber-700 dark:text-amber-400' : 'text-foreground'"
                >
                    {{ col.label }}
                </span>
                <span
                    v-if="col.subLabel"
                    class="text-[10px]"
                    :class="col.isToday ? 'text-amber-600 dark:text-amber-500' : 'text-muted-foreground'"
                >
                    {{ col.subLabel }}
                </span>
            </div>
        </div>
    </div>
</template>
