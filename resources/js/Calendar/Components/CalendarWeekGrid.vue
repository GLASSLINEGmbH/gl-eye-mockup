<script setup lang="ts">
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { format, startOfWeek, endOfWeek, eachDayOfInterval, isSameDay, isToday, getHours, getMinutes, differenceInMinutes, parseISO } from 'date-fns';
import { enUS, de } from 'date-fns/locale';
import { cn } from '@/shared/lib/utils';
import type { CalendarEvent } from '@/Calendar/Types/CalendarEvent';
import { ScrollArea } from '@/shared/components/ui/scroll-area';

const { t, locale } = useI18n();
const dateLocale = computed(() => (locale.value === 'de' ? de : enUS));

const props = defineProps<{
    currentDate: Date;
    events: CalendarEvent[];
    view: 'week' | 'day';
}>();

const emit = defineEmits<{
    'event-click': [event: CalendarEvent];
    'time-click': [date: Date];
}>();

// Generate visible days based on view
const visibleDays = computed(() => {
    if (props.view === 'day') {
        return [props.currentDate];
    }
    const start = startOfWeek(props.currentDate, { weekStartsOn: 1 }); // Monday start
    const end = endOfWeek(props.currentDate, { weekStartsOn: 1 });
    return eachDayOfInterval({ start, end });
});

// Generate time slots (24 hours)
const hours = Array.from({ length: 24 }, (_, i) => i);

// Helper to filter events for a specific day
const getEventsForDay = (date: Date) => {
    return props.events.filter(event => {
        const eventStart = parseISO(event.starts_at);
        return isSameDay(eventStart, date) && !event.all_day;
    });
};

const getAllDayEventsForDay = (date: Date) => {
    return props.events.filter(event => {
        const eventStart = parseISO(event.starts_at);
        return isSameDay(eventStart, date) && event.all_day;
    });
};

// Calculate event position and style
const getEventStyle = (event: CalendarEvent) => {
    const start = parseISO(event.starts_at);
    const end = parseISO(event.ends_at);
    
    const startMinutes = getHours(start) * 60 + getMinutes(start);
    const duration = differenceInMinutes(end, start);
    
    // Top position: percentage of day (1440 minutes)
    const top = (startMinutes / 1440) * 100;
    
    // Height: percentage of day, min-height 20px
    const heightPercentage = (duration / 1440) * 100;
    const height = Math.max(heightPercentage, (30 / 1440) * 100); // Minimum 30 mins visual height

    return {
        top: `${top}%`,
        height: `${height}%`,
        backgroundColor: event.event_type.color + '20', // 20 = 12% opacity
        borderColor: event.event_type.color,
        color: event.event_type.color,
    };
};

const handleTimeClick = (day: Date, hour: number) => {
    const date = new Date(day);
    date.setHours(hour, 0, 0, 0);
    emit('time-click', date);
};
</script>

<template>
    <div class="flex flex-col flex-1 h-full overflow-hidden bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl border border-zinc-200 dark:border-white/5 rounded-xl shadow-sm">
        
        <!-- Header: Days -->
        <div class="flex border-b border-zinc-200 dark:border-white/5">
            <!-- Time Axis Header Placeholder -->
            <div class="w-16 shrink-0 border-r border-zinc-200 dark:border-white/5 bg-white/5"></div>
            
            <!-- Days Header -->
            <div class="flex-1 grid" :class="view === 'day' ? 'grid-cols-1' : 'grid-cols-7'">
                <div 
                    v-for="day in visibleDays" 
                    :key="day.toString()"
                    class="py-3 px-2 text-center border-r border-zinc-200 dark:border-white/5 last:border-r-0"
                    :class="{ 'bg-primary/5': isToday(day) }"
                >
                    <div class="text-xs font-medium text-muted-foreground uppercase mb-1">
                        {{ format(day, 'EEE', { locale: dateLocale }) }}
                    </div>
                    <div 
                        class="text-xl font-bold w-10 h-10 mx-auto flex items-center justify-center rounded-full transition-colors"
                        :class="isToday(day) ? 'bg-primary text-primary-foreground shadow-sm' : 'text-foreground'"
                    >
                        {{ format(day, 'd') }}
                    </div>
                    
                    <!-- All Day Events Summary (Simplified) -->
                    <div class="mt-2 space-y-1">
                        <div 
                            v-for="event in getAllDayEventsForDay(day)"
                            :key="event.id"
                            class="text-[10px] px-1.5 py-0.5 rounded-sm truncate text-white font-medium"
                            :style="{ backgroundColor: event.event_type.color }"
                            @click.stop="emit('event-click', event)"
                        >
                            {{ event.title }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scrollable Grid -->
        <ScrollArea class="flex-1">
            <div class="flex min-h-[800px]"> <!-- Ensure height for scrolling -->
                
                <!-- Time Axis -->
                <div class="w-16 shrink-0 border-r border-zinc-200 dark:border-white/5 bg-white/5 flex flex-col">
                    <div 
                        v-for="hour in hours" 
                        :key="hour" 
                        class="flex-1 min-h-[60px] relative border-b border-zinc-200 dark:border-white/5 last:border-b-0"
                    >
                        <span class="absolute -top-3 right-2 text-xs text-muted-foreground bg-background px-1 z-10">
                            {{ hour }}:00
                        </span>
                    </div>
                </div>

                <!-- Days Columns -->
                <div class="flex-1 grid bg-background/50 relative" :class="view === 'day' ? 'grid-cols-1' : 'grid-cols-7'">
                    <!-- Horizontal Hour Lines Background -->
                     <div class="absolute inset-x-0 inset-y-0 flex flex-col pointer-events-none">
                        <div 
                            v-for="hour in hours" 
                            :key="'line-'+hour" 
                            class="flex-1 min-h-[60px] border-b border-zinc-200/50 dark:border-white/5 last:border-b-0"
                        ></div>
                    </div>

                    <!-- Day Columns -->
                    <div 
                        v-for="day in visibleDays" 
                        :key="day.toString()"
                        class="relative border-r border-zinc-200 dark:border-white/5 last:border-r-0 group"
                    >
                        <!-- Clickable Time Slots (Overlay) -->
                         <div class="absolute inset-0 flex flex-col z-0">
                            <div 
                                v-for="hour in hours" 
                                :key="'slot-'+hour" 
                                class="flex-1 min-h-[60px] hover:bg-white/5 cursor-pointer transition-colors"
                                @click="handleTimeClick(day, hour)"
                            ></div>
                        </div>

                        <!-- Current Time Indicator (if today) -->
                        <div 
                            v-if="isToday(day)"
                            class="absolute w-full border-t-2 border-red-500 z-20 pointer-events-none flex items-center"
                            :style="{ top: ((getHours(new Date()) * 60 + getMinutes(new Date())) / 1440 * 100) + '%' }"
                        >
                             <div class="w-2 h-2 rounded-full bg-red-500 -ml-1"></div>
                        </div>

                        <!-- Events -->
                        <div 
                            v-for="event in getEventsForDay(day)"
                            :key="event.id"
                            class="absolute inset-x-1 border rounded-md px-2 py-1 text-xs cursor-pointer hover:brightness-110 active:scale-[0.98] transition-all overflow-hidden z-10 shadow-sm"
                            :style="getEventStyle(event)"
                            @click.stop="emit('event-click', event)"
                        >
                            <div class="font-bold truncate">{{ event.title }}</div>
                            <div class="truncate opacity-80">{{ format(parseISO(event.starts_at), 'HH:mm') }} - {{ format(parseISO(event.ends_at), 'HH:mm') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </ScrollArea>
    </div>
</template>
