<script setup lang="ts">
import { computed } from 'vue';
import type { CalendarEvent } from '@/Calendar/Types/CalendarEvent';
import type { EventPosition } from '@/Calendar/Composables/useGanttTimeline';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/shared/components/ui/tooltip';

const props = defineProps<{
    event: CalendarEvent;
    position: EventPosition;
    formatTimeRange: (event: CalendarEvent) => string;
}>();

const emit = defineEmits<{
    click: [event: CalendarEvent];
}>();

const style = computed(() => ({
    left: `${props.position.left}%`,
    width: `${props.position.width}%`,
    minWidth: `${props.position.minWidth}px`,
    backgroundColor: props.event.event_type.color + '20',
    borderColor: props.event.event_type.color,
}));

const statusDot = computed(() => {
    const colors: Record<string, string> = {
        pending: 'bg-amber-500',
        confirmed: 'bg-emerald-500',
        cancelled: 'bg-red-500',
    };
    return colors[props.event.status.value] || 'bg-gray-500';
});
</script>

<template>
    <TooltipProvider>
        <Tooltip :delay-duration="200">
            <TooltipTrigger as-child>
                <div
                    class="absolute top-1 h-7 rounded-md border-l-3 px-2 py-1 cursor-pointer
                           hover:brightness-110 active:scale-[0.99] transition-all
                           flex items-center gap-1.5 overflow-hidden shadow-sm"
                    :style="style"
                    @click.stop="emit('click', event)"
                >
                    <span
                        class="w-1.5 h-1.5 rounded-full shrink-0"
                        :class="statusDot"
                    />
                    <span
                        class="text-xs font-medium truncate"
                        :style="{ color: event.event_type.color }"
                    >
                        {{ event.title }}
                    </span>
                </div>
            </TooltipTrigger>
            <TooltipContent side="top" class="max-w-xs">
                <div class="space-y-1">
                    <div class="font-semibold">{{ event.title }}</div>
                    <div class="text-xs text-muted-foreground">
                        {{ formatTimeRange(event) }}
                    </div>
                    <div v-if="event.location" class="text-xs text-muted-foreground">
                        📍 {{ event.location }}
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span
                            class="px-1.5 py-0.5 rounded text-white text-[10px]"
                            :style="{ backgroundColor: event.event_type.color }"
                        >
                            {{ event.event_type.label }}
                        </span>
                        <span
                            class="px-1.5 py-0.5 rounded text-white text-[10px]"
                            :style="{ backgroundColor: event.status.value === 'confirmed' ? '#10B981' : event.status.value === 'cancelled' ? '#EF4444' : '#F59E0B' }"
                        >
                            {{ event.status.label }}
                        </span>
                    </div>
                </div>
            </TooltipContent>
        </Tooltip>
    </TooltipProvider>
</template>
