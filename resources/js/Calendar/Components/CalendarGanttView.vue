<script setup lang="ts">
import { computed, toRef } from 'vue';
import { useI18n } from 'vue-i18n';
import type { CalendarEvent, GanttUser, GanttScale } from '@/Calendar/Types/CalendarEvent';
import { useGanttTimeline } from '@/Calendar/Composables/useGanttTimeline';
import GanttTimelineHeader from './GanttTimelineHeader.vue';
import GanttUserRow from './GanttUserRow.vue';
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';

const { t } = useI18n();

const props = defineProps<{
    currentDate: Date;
    events: CalendarEvent[];
    ganttUsers: GanttUser[];
    eventsByUser: Record<number, number[]>;
    scale: GanttScale;
}>();

const emit = defineEmits<{
    'event-click': [event: CalendarEvent];
    'scale-change': [scale: GanttScale];
}>();

// Refs for timeline composable
const currentDateRef = toRef(props, 'currentDate');
const scaleRef = toRef(props, 'scale');

// Use timeline composable
const {
    timelineColumns,
    columnWidth,
    getEventPosition,
    currentTimePosition,
    formatEventTimeRange,
} = useGanttTimeline(currentDateRef, scaleRef);

// Scale options
const scaleOptions: { value: GanttScale; label: string }[] = [
    { value: 'day', label: t('calendar.scale_day') },
    { value: 'week', label: t('calendar.scale_week') },
    { value: 'month', label: t('calendar.scale_month') },
];

// Check if there are any users/events to display
const hasData = computed(() => props.ganttUsers.length > 0);
</script>

<template>
    <div class="flex flex-col h-full overflow-hidden bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl border border-zinc-200 dark:border-white/5 rounded-xl shadow-sm">
        <!-- Scale Selector -->
        <div class="flex items-center justify-between px-4 py-2 border-b border-zinc-200 dark:border-white/5 bg-white/30 dark:bg-zinc-900/30">
            <span class="text-sm font-medium text-muted-foreground">
                {{ t('calendar.timeline_scale') }}
            </span>
            <div class="flex gap-1">
                <Button
                    v-for="option in scaleOptions"
                    :key="option.value"
                    :variant="scale === option.value ? 'default' : 'ghost'"
                    size="sm"
                    @click="emit('scale-change', option.value)"
                >
                    {{ option.label }}
                </Button>
            </div>
        </div>

        <!-- Empty State -->
        <div
            v-if="!hasData"
            class="flex-1 flex items-center justify-center"
        >
            <div class="text-center text-muted-foreground">
                <svg
                    class="w-12 h-12 mx-auto mb-3 opacity-50"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                </svg>
                <p class="text-sm">{{ t('calendar.no_events_in_range') }}</p>
            </div>
        </div>

        <!-- Gantt Grid -->
        <ScrollArea v-else class="flex-1">
            <div class="w-full" :style="{ minWidth: (192 + timelineColumns.length * columnWidth) + 'px' }">
                <!-- Timeline Header -->
                <GanttTimelineHeader
                    :columns="timelineColumns"
                    :column-width="columnWidth"
                    :scale="scale"
                />

                <!-- User Rows -->
                <div class="relative">
                    <!-- Current Time Indicator -->
                    <div
                        v-if="currentTimePosition !== null"
                        class="absolute top-0 bottom-0 w-0.5 bg-red-500 z-30 pointer-events-none"
                        :style="{ left: `calc(192px + ${currentTimePosition}%)` }"
                    >
                        <div class="absolute -top-1 -left-1 w-2.5 h-2.5 rounded-full bg-red-500" />
                    </div>

                    <!-- User Rows -->
                    <GanttUserRow
                        v-for="user in ganttUsers"
                        :key="user.id"
                        :user="user"
                        :events="events"
                        :event-ids="eventsByUser[user.id] || []"
                        :columns="timelineColumns"
                        :column-width="columnWidth"
                        :get-event-position="getEventPosition"
                        :format-time-range="formatEventTimeRange"
                        @event-click="emit('event-click', $event)"
                    />
                </div>
            </div>
            <ScrollBar orientation="horizontal" />
        </ScrollArea>
    </div>
</template>
