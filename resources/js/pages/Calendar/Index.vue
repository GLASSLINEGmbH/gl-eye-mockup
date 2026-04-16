<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="t('calendar.title')" />

        <div class="flex flex-1 flex-col gap-6">
            <!-- Header -->
            <CalendarHeader @create="openCreateDialog" />

            <!-- Navigation -->
            <CalendarNavigation
                :current-date="currentDate"
                v-model:current-view="currentView"
                @previous="previous"
                @next="next"
                @today="goToToday"
            />

            <!-- Calendar Grid -->
            <CalendarMonthGrid
                v-if="currentView === 'month'"
                :current-date="currentDate"
                :events="events"
                @select-date="selectDate"
                @event-click="openEventDialog"
            />

            <!-- Week/Day Calendar Grid -->
            <CalendarWeekGrid
                v-else-if="currentView === 'week' || currentView === 'day'"
                :current-date="currentDate"
                :events="events"
                :view="currentView"
                @event-click="openEventDialog"
                @time-click="handleTimeClick"
            />

            <!-- Gantt View -->
            <CalendarGanttView
                v-else-if="currentView === 'gantt'"
                :current-date="currentDate"
                :events="events"
                :gantt-users="ganttUsers"
                :events-by-user="eventsByUser"
                :scale="ganttScale"
                @event-click="openEventDialog"
                @scale-change="(scale) => ganttScale = scale"
            />

            <!-- Event Legend -->
            <CalendarLegend :event-types="eventTypes" />
        </div>

        <!-- Unified Event Dialog (View/Edit/Create with sliding animation) -->
        <EventDialog
            v-model:open="dialogOpen"
            :event="selectedEvent"
            :event-types="eventTypes"
            :event-statuses="eventStatuses"
            :recurrence-patterns="recurrencePatterns"
            :users="users"
            :initial-date="selectedDate"
            :mode="dialogMode"
            @saved="handleEventSaved"
            @deleted="handleEventDeleted"
        />
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { format, startOfMonth, endOfMonth, startOfWeek, endOfWeek } from 'date-fns';
import { useI18n } from 'vue-i18n';
import { addMonths, subMonths, addWeeks, subWeeks, addDays, subDays } from 'date-fns';
import AppLayout from '@/layouts/AppLayout.vue';
import CalendarHeader from '@/Calendar/Components/CalendarHeader.vue';
import CalendarNavigation from '@/Calendar/Components/CalendarNavigation.vue';
import CalendarMonthGrid from '@/Calendar/Components/CalendarMonthGrid.vue';
import CalendarWeekGrid from '@/Calendar/Components/CalendarWeekGrid.vue';
import CalendarGanttView from '@/Calendar/Components/CalendarGanttView.vue';
import CalendarLegend from '@/Calendar/Components/CalendarLegend.vue';
import EventDialog from '@/Calendar/Components/EventDialog.vue';
import type { CalendarEvent, EventType, EventStatus, RecurrencePattern, GanttUser, GanttScale, CalendarView } from '@/Calendar/Types/CalendarEvent';

const { t } = useI18n();

interface User {
    id: number;
    name: string;
}

interface Props {
    events: CalendarEvent[];
    filters: {
        start: string;
        end: string;
        view?: string;
    };
    ganttUsers: GanttUser[];
    eventsByUser: Record<number, number[]>;
    eventTypes: EventType[];
    eventStatuses: EventStatus[];
    recurrencePatterns: RecurrencePattern[];
    users?: User[];
}

const props = defineProps<Props>();

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: t('calendar.title'), href: '/calendar', title: t('calendar.title') },
];

// View state - initialize from server-provided filter if available
const currentView = ref<CalendarView>((props.filters.view as CalendarView) || 'month');
const currentDate = ref(new Date());
const selectedDate = ref<Date | null>(null);
const ganttScale = ref<GanttScale>('day');

// Helper to get date range based on current view and date
const getDateRange = (view: CalendarView, date: Date) => {
    switch (view) {
        case 'month':
            return {
                start: format(startOfMonth(date), 'yyyy-MM-dd'),
                end: format(endOfMonth(date), 'yyyy-MM-dd'),
            };
        case 'week':
        case 'day':
        case 'gantt':
            const weekStart = startOfWeek(date, { weekStartsOn: 1 });
            const weekEnd = endOfWeek(date, { weekStartsOn: 1 });
            return {
                start: format(weekStart, 'yyyy-MM-dd'),
                end: format(weekEnd, 'yyyy-MM-dd'),
            };
        default:
            return {
                start: format(startOfMonth(date), 'yyyy-MM-dd'),
                end: format(endOfMonth(date), 'yyyy-MM-dd'),
            };
    }
};

// Reload data from server with current view and date range
const reloadCalendarData = (view: CalendarView, date: Date) => {
    const range = getDateRange(view, date);
    router.get('/calendar', {
        view,
        start: range.start,
        end: range.end,
    }, {
        preserveState: true,
        preserveScroll: true,
        only: ['events', 'ganttUsers', 'eventsByUser', 'filters'],
    });
};

// Watch for view changes - reload data when switching to/from gantt
watch(currentView, (newView, oldView) => {
    // Always reload when switching to gantt (needs grouped data)
    // Also reload when switching away from gantt to get regular data
    if (newView === 'gantt' || oldView === 'gantt') {
        reloadCalendarData(newView, currentDate.value);
    }
});

// Navigation
const previous = () => {
    let newDate: Date;
    switch (currentView.value) {
        case 'month':
            newDate = subMonths(currentDate.value, 1);
            break;
        case 'week':
        case 'gantt':
            newDate = subWeeks(currentDate.value, 1);
            break;
        case 'day':
            newDate = subDays(currentDate.value, 1);
            break;
        default:
            newDate = currentDate.value;
    }
    currentDate.value = newDate;
    // Reload data for Gantt view when navigating
    if (currentView.value === 'gantt') {
        reloadCalendarData(currentView.value, newDate);
    }
};

const next = () => {
    let newDate: Date;
    switch (currentView.value) {
        case 'month':
            newDate = addMonths(currentDate.value, 1);
            break;
        case 'week':
        case 'gantt':
            newDate = addWeeks(currentDate.value, 1);
            break;
        case 'day':
            newDate = addDays(currentDate.value, 1);
            break;
        default:
            newDate = currentDate.value;
    }
    currentDate.value = newDate;
    // Reload data for Gantt view when navigating
    if (currentView.value === 'gantt') {
        reloadCalendarData(currentView.value, newDate);
    }
};

const goToToday = () => {
    const newDate = new Date();
    currentDate.value = newDate;
    // Reload data for Gantt view when navigating
    if (currentView.value === 'gantt') {
        reloadCalendarData(currentView.value, newDate);
    }
};

// Unified Dialog State
const dialogOpen = ref(false);
const dialogMode = ref<'view' | 'edit' | 'create'>('view');
const selectedEvent = ref<CalendarEvent | null>(null);

const openCreateDialog = () => {
    selectedEvent.value = null;
    dialogMode.value = 'create';
    dialogOpen.value = true;
};

const openEventDialog = (event: CalendarEvent) => {
    selectedEvent.value = event;
    dialogMode.value = 'view';
    dialogOpen.value = true;
};

const selectDate = (date: Date) => {
    selectedDate.value = date;
    selectedEvent.value = null;
    dialogMode.value = 'create';
    dialogOpen.value = true;
};

const handleTimeClick = (date: Date) => {
    selectedDate.value = date;
    selectedEvent.value = null;
    dialogMode.value = 'create';
    dialogOpen.value = true;
};

const handleEventSaved = () => {
    dialogOpen.value = false;
    selectedEvent.value = null;
};

const handleEventDeleted = () => {
    dialogOpen.value = false;
    selectedEvent.value = null;
};
</script>
