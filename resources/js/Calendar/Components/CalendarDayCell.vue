<template>
    <div
        class="bg-white dark:bg-zinc-900 p-2 cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors border-r border-b border-zinc-200 dark:border-zinc-700"
        :class="{
            'text-muted-foreground': !day.isCurrentMonth,
            'ring-2 ring-primary ring-inset': day.isToday
        }"
        @click="$emit('click')"
    >
        <div class="text-sm font-medium mb-1" :class="{ 'text-primary': day.isToday }">
            {{ day.dayNumber }}
        </div>
        <!-- Events for this day -->
        <div class="space-y-1">
            <div
                v-for="event in displayEvents"
                :key="event.id"
                class="text-xs px-1.5 py-0.5 rounded truncate cursor-pointer hover:opacity-80 transition-opacity"
                :style="{ backgroundColor: event.color, color: getContrastColor(event.color) }"
                @click.stop="$emit('event-click', event)"
            >
                {{ event.title }}
            </div>
            <div
                v-if="hiddenCount > 0"
                class="text-xs text-muted-foreground px-1.5"
            >
                +{{ hiddenCount }} more
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { CalendarEvent } from '@/Calendar/Types/CalendarEvent';

interface CalendarDay {
    date: Date;
    dayNumber: number;
    isCurrentMonth: boolean;
    isToday: boolean;
}

interface Props {
    day: CalendarDay;
    events: CalendarEvent[];
    maxEvents?: number;
}

const props = withDefaults(defineProps<Props>(), {
    maxEvents: 3,
});

defineEmits<{
    click: [];
    'event-click': [event: CalendarEvent];
}>();

const displayEvents = computed(() => props.events.slice(0, props.maxEvents));
const hiddenCount = computed(() => Math.max(0, props.events.length - props.maxEvents));

const getContrastColor = (hexColor: string): string => {
    const hex = hexColor.replace('#', '');
    const r = parseInt(hex.substr(0, 2), 16);
    const g = parseInt(hex.substr(2, 2), 16);
    const b = parseInt(hex.substr(4, 2), 16);
    const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
    return luminance > 0.5 ? '#000000' : '#FFFFFF';
};
</script>
