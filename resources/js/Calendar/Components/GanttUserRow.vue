<script setup lang="ts">
import { computed } from 'vue';
import type { CalendarEvent, GanttUser } from '@/Calendar/Types/CalendarEvent';
import type { EventPosition, TimelineColumn } from '@/Calendar/Composables/useGanttTimeline';
import GanttEventBar from './GanttEventBar.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';

const props = defineProps<{
    user: GanttUser;
    events: CalendarEvent[];
    eventIds: number[];
    columns: TimelineColumn[];
    columnWidth: number;
    getEventPosition: (event: CalendarEvent) => EventPosition | null;
    formatTimeRange: (event: CalendarEvent) => string;
}>();

const emit = defineEmits<{
    'event-click': [event: CalendarEvent];
}>();

// Get initials for avatar fallback
const initials = computed(() => {
    const parts = props.user.name.split(' ');
    if (parts.length >= 2) {
        return parts[0][0] + parts[parts.length - 1][0];
    }
    return parts[0].substring(0, 2);
});

// Filter events for this user based on eventIds
const userEvents = computed(() => {
    return props.events.filter(e => props.eventIds.includes(e.id));
});

// Calculate positioned events
const positionedEvents = computed(() => {
    return userEvents.value
        .map(event => ({
            event,
            position: props.getEventPosition(event),
        }))
        .filter(item => item.position !== null) as { event: CalendarEvent; position: EventPosition }[];
});
</script>

<template>
    <div class="flex border-b border-zinc-200 dark:border-white/5 last:border-b-0 min-h-[40px] hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
        <!-- User Info (sticky left) -->
        <div class="w-48 shrink-0 flex items-center gap-2 px-3 py-2 border-r border-zinc-200 dark:border-white/5 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-sm sticky left-0 z-10">
            <Avatar class="h-7 w-7">
                <AvatarImage v-if="user.avatar" :src="user.avatar" :alt="user.name" />
                <AvatarFallback class="text-xs bg-primary/10 text-primary">
                    {{ initials }}
                </AvatarFallback>
            </Avatar>
            <span class="text-sm font-medium truncate text-foreground">
                {{ user.name }}
            </span>
        </div>

        <!-- Timeline Row -->
        <div class="flex-1 relative min-w-0">
            <!-- Column Grid Lines -->
            <div class="absolute inset-0 flex">
                <div
                    v-for="col in columns"
                    :key="col.key"
                    class="flex-1 border-r border-zinc-200/50 dark:border-white/5 last:border-r-0"
                    :class="{ 'bg-amber-50/30 dark:bg-amber-900/10': col.isToday, 'bg-zinc-100/30 dark:bg-zinc-800/20': col.isWeekend && !col.isToday }"
                    :style="{ minWidth: columnWidth + 'px' }"
                />
            </div>

            <!-- Event Bars -->
            <GanttEventBar
                v-for="{ event, position } in positionedEvents"
                :key="event.id"
                :event="event"
                :position="position"
                :format-time-range="formatTimeRange"
                @click="emit('event-click', $event)"
            />
        </div>
    </div>
</template>
