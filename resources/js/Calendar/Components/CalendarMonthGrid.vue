<template>
    <Card class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm flex-1">
        <CardContent class="p-4 h-full flex flex-col">
            <div class="grid grid-cols-7 grid-rows-[auto_repeat(6,1fr)] rounded-lg overflow-hidden border-l border-t border-zinc-200 dark:border-zinc-700 flex-1">
                <!-- Day Headers -->
                <div
                    v-for="day in weekDays"
                    :key="day"
                    class="bg-zinc-50 dark:bg-zinc-800 py-2 text-center text-xs font-medium text-muted-foreground border-r border-b border-zinc-200 dark:border-zinc-700"
                >
                    {{ day }}
                </div>
                
                <!-- Calendar Days -->
                <CalendarDayCell
                    v-for="(day, index) in calendarDays"
                    :key="index"
                    :day="day"
                    :events="getEventsForDay(day.date)"
                    @click="$emit('select-date', day.date)"
                    @event-click="$emit('event-click', $event)"
                />
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { Card, CardContent } from '@/shared/components/ui/card';
import CalendarDayCell from './CalendarDayCell.vue';
import type { CalendarEvent } from '@/Calendar/Types/CalendarEvent';

interface CalendarDay {
    date: Date;
    dayNumber: number;
    isCurrentMonth: boolean;
    isToday: boolean;
}

interface Props {
    currentDate: Date;
    events: CalendarEvent[];
}

const props = defineProps<Props>();

defineEmits<{
    'select-date': [date: Date];
    'event-click': [event: CalendarEvent];
}>();

const weekDays = computed(() => {
    const days = [];
    const formatter = new Intl.DateTimeFormat('default', { weekday: 'short' });
    for (let i = 0; i < 7; i++) {
        const date = new Date(2024, 0, i + 1);
        days.push(formatter.format(date));
    }
    return days;
});

const calendarDays = computed((): CalendarDay[] => {
    const year = props.currentDate.getFullYear();
    const month = props.currentDate.getMonth();
    
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    
    const days: CalendarDay[] = [];
    const today = new Date();
    
    let startOffset = firstDay.getDay() - 1;
    if (startOffset < 0) startOffset = 6;
    
    // Previous month days
    for (let i = startOffset; i > 0; i--) {
        const date = new Date(year, month, 1 - i);
        days.push({
            date,
            dayNumber: date.getDate(),
            isCurrentMonth: false,
            isToday: false,
        });
    }
    
    // Current month days
    for (let i = 1; i <= lastDay.getDate(); i++) {
        const date = new Date(year, month, i);
        days.push({
            date,
            dayNumber: i,
            isCurrentMonth: true,
            isToday: date.toDateString() === today.toDateString(),
        });
    }
    
    // Next month days to fill the grid
    const remaining = 42 - days.length;
    for (let i = 1; i <= remaining; i++) {
        const date = new Date(year, month + 1, i);
        days.push({
            date,
            dayNumber: i,
            isCurrentMonth: false,
            isToday: false,
        });
    }
    
    return days;
});

const getEventsForDay = (date: Date): CalendarEvent[] => {
    if (!props.events) return [];
    
    const toLocalYMD = (d: Date) => {
        return d.getFullYear() + '-' + 
               String(d.getMonth() + 1).padStart(2, '0') + '-' + 
               String(d.getDate()).padStart(2, '0');
    };

    const dateStr = toLocalYMD(date);

    return props.events.filter((event) => {
        const start = new Date(event.starts_at);
        const end = new Date(event.ends_at);
        
        const eventStart = toLocalYMD(start);
        const eventEnd = toLocalYMD(end);
        
        return dateStr >= eventStart && dateStr <= eventEnd;
    });
};
</script>
