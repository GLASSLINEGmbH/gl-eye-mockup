import { computed, type Ref } from 'vue';
import type { CalendarEvent, GanttScale } from '../Types/CalendarEvent';

export interface TimelineColumn {
    key: string;
    label: string;
    subLabel?: string;
    date: Date;
    isToday: boolean;
    isWeekend: boolean;
}

export interface EventPosition {
    left: number; // percentage
    width: number; // percentage
    minWidth: number; // pixels (minimum for visibility)
}

export function useGanttTimeline(
    currentDate: Ref<Date>,
    scale: Ref<GanttScale>
) {
    /**
     * Get the start of the timeline based on scale.
     */
    const timelineStart = computed(() => {
        const date = new Date(currentDate.value);
        switch (scale.value) {
            case 'day':
                return new Date(date.getFullYear(), date.getMonth(), date.getDate(), 0, 0, 0);
            case 'week':
                // Start from Monday of the current week
                const dayOfWeek = date.getDay();
                const diff = date.getDate() - dayOfWeek + (dayOfWeek === 0 ? -6 : 1);
                return new Date(date.getFullYear(), date.getMonth(), diff, 0, 0, 0);
            case 'month':
                return new Date(date.getFullYear(), date.getMonth(), 1, 0, 0, 0);
            default:
                return date;
        }
    });

    /**
     * Get the end of the timeline based on scale.
     */
    const timelineEnd = computed(() => {
        const start = timelineStart.value;
        switch (scale.value) {
            case 'day':
                return new Date(start.getFullYear(), start.getMonth(), start.getDate(), 23, 59, 59);
            case 'week':
                const endOfWeek = new Date(start);
                endOfWeek.setDate(start.getDate() + 6);
                endOfWeek.setHours(23, 59, 59);
                return endOfWeek;
            case 'month':
                return new Date(start.getFullYear(), start.getMonth() + 1, 0, 23, 59, 59);
            default:
                return start;
        }
    });

    /**
     * Total duration of the timeline in milliseconds.
     */
    const timelineDuration = computed(() => {
        return timelineEnd.value.getTime() - timelineStart.value.getTime();
    });

    /**
     * Minimum column width in pixels based on scale.
     * Columns will expand to fill available space but won't shrink below this.
     */
    const minColumnWidth = computed(() => {
        switch (scale.value) {
            case 'day':
                return 50; // min pixels per hour
            case 'week':
                return 100; // min pixels per day
            case 'month':
                return 35; // min pixels per day
            default:
                return 50;
        }
    });

    /**
     * Legacy columnWidth for compatibility - uses minColumnWidth.
     */
    const columnWidth = minColumnWidth;

    /**
     * Total timeline width in pixels.
     */
    const totalWidth = computed(() => {
        return timelineColumns.value.length * columnWidth.value;
    });

    /**
     * Generate timeline columns based on scale.
     */
    const timelineColumns = computed((): TimelineColumn[] => {
        const columns: TimelineColumn[] = [];
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        switch (scale.value) {
            case 'day': {
                // 24 hours
                for (let hour = 0; hour < 24; hour++) {
                    const date = new Date(timelineStart.value);
                    date.setHours(hour);
                    columns.push({
                        key: `hour-${hour}`,
                        label: `${hour.toString().padStart(2, '0')}:00`,
                        date,
                        isToday: date.toDateString() === today.toDateString(),
                        isWeekend: false,
                    });
                }
                break;
            }
            case 'week': {
                // 7 days
                const weekDays = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];
                for (let day = 0; day < 7; day++) {
                    const date = new Date(timelineStart.value);
                    date.setDate(date.getDate() + day);
                    const dayOfWeek = date.getDay();
                    columns.push({
                        key: `day-${day}`,
                        label: weekDays[day],
                        subLabel: date.getDate().toString(),
                        date,
                        isToday: date.toDateString() === today.toDateString(),
                        isWeekend: dayOfWeek === 0 || dayOfWeek === 6,
                    });
                }
                break;
            }
            case 'month': {
                // Days of the month
                const daysInMonth = new Date(
                    timelineStart.value.getFullYear(),
                    timelineStart.value.getMonth() + 1,
                    0
                ).getDate();
                for (let day = 1; day <= daysInMonth; day++) {
                    const date = new Date(
                        timelineStart.value.getFullYear(),
                        timelineStart.value.getMonth(),
                        day
                    );
                    const dayOfWeek = date.getDay();
                    columns.push({
                        key: `day-${day}`,
                        label: day.toString(),
                        date,
                        isToday: date.toDateString() === today.toDateString(),
                        isWeekend: dayOfWeek === 0 || dayOfWeek === 6,
                    });
                }
                break;
            }
        }

        return columns;
    });

    /**
     * Calculate event position and width as percentages.
     */
    function getEventPosition(event: CalendarEvent): EventPosition | null {
        const eventStart = new Date(event.starts_at);
        const eventEnd = new Date(event.ends_at);
        const tlStart = timelineStart.value.getTime();
        const tlEnd = timelineEnd.value.getTime();
        const tlDuration = timelineDuration.value;

        // Check if event is visible in current timeline
        if (eventEnd.getTime() < tlStart || eventStart.getTime() > tlEnd) {
            return null; // Event not visible
        }

        // Clamp event to timeline boundaries
        const visibleStart = Math.max(eventStart.getTime(), tlStart);
        const visibleEnd = Math.min(eventEnd.getTime(), tlEnd);

        // Calculate position as percentage
        const left = ((visibleStart - tlStart) / tlDuration) * 100;
        const width = ((visibleEnd - visibleStart) / tlDuration) * 100;

        return {
            left,
            width: Math.max(width, 0.5), // Minimum 0.5% for visibility
            minWidth: 60, // Minimum 60px width for readability
        };
    }

    /**
     * Get the current time indicator position (percentage).
     */
    const currentTimePosition = computed(() => {
        const now = new Date();
        const tlStart = timelineStart.value.getTime();
        const tlEnd = timelineEnd.value.getTime();

        if (now.getTime() < tlStart || now.getTime() > tlEnd) {
            return null; // Current time not in view
        }

        return ((now.getTime() - tlStart) / timelineDuration.value) * 100;
    });

    /**
     * Check if an event spans multiple days.
     */
    function isMultiDayEvent(event: CalendarEvent): boolean {
        const start = new Date(event.starts_at);
        const end = new Date(event.ends_at);
        return start.toDateString() !== end.toDateString();
    }

    /**
     * Format time range for display.
     */
    function formatEventTimeRange(event: CalendarEvent): string {
        const start = new Date(event.starts_at);
        const end = new Date(event.ends_at);

        if (event.all_day) {
            return 'Ganztägig';
        }

        const formatTime = (d: Date) =>
            `${d.getHours().toString().padStart(2, '0')}:${d.getMinutes().toString().padStart(2, '0')}`;

        if (isMultiDayEvent(event)) {
            const formatDate = (d: Date) => `${d.getDate()}.${d.getMonth() + 1}`;
            return `${formatDate(start)} ${formatTime(start)} - ${formatDate(end)} ${formatTime(end)}`;
        }

        return `${formatTime(start)} - ${formatTime(end)}`;
    }

    return {
        timelineStart,
        timelineEnd,
        timelineDuration,
        columnWidth,
        minColumnWidth,
        totalWidth,
        timelineColumns,
        getEventPosition,
        currentTimePosition,
        isMultiDayEvent,
        formatEventTimeRange,
    };
}
