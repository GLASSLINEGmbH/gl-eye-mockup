export interface CalendarEvent {
    id: number;
    title: string;
    description: string | null;
    location: string | null;
    starts_at: string; // ISO8601
    ends_at: string; // ISO8601
    all_day: boolean;
    color: string;
    status: {
        value: 'pending' | 'confirmed' | 'cancelled';
        label: string;
    };
    event_type: {
        value: 'visit' | 'meeting' | 'call' | 'other';
        label: string;
        color: string;
    };
    custom_type_label: string | null;
    source_type: 'manual' | 'visit_auto';
    source_id: number | null;
    is_from_visit: boolean;
    recurrence_pattern: {
        value: 'none' | 'daily' | 'weekly' | 'monthly' | 'yearly';
        label: string;
    };
    recurrence_end_date: string | null;
    is_recurring: boolean;
    created_by: number;
    creator?: {
        id: number;
        name: string;
        email: string;
    };
    can_edit: boolean;
    can_delete: boolean;
    participants?: Participant[];
    created_at: string;
    updated_at: string;
}

export interface Participant {
    id: number;
    type: 'User' | 'Customer' | 'Lead';
    participant_id: number;
    role: {
        value: 'organizer' | 'lead' | 'customer' | 'other';
        label: string;
    };
    status: {
        value: 'pending' | 'accepted' | 'declined';
        label: string;
    };
    display_name: string;
}

export interface EventType {
    value: 'visit' | 'meeting' | 'call' | 'other';
    label: string;
    color: string;
}

export interface EventStatus {
    value: 'pending' | 'confirmed' | 'cancelled';
    label: string;
    color: string;
}

export interface RecurrencePattern {
    value: 'none' | 'daily' | 'weekly' | 'monthly' | 'yearly';
    label: string;
}

export interface CalendarFilters {
    start: string;
    end: string;
    event_type?: string;
    status?: string;
    search?: string;
}

export interface CalendarEventFormData {
    title: string;
    description?: string;
    location?: string;
    starts_at: string;
    ends_at: string;
    all_day?: boolean;
    color?: string;
    status?: string;
    event_type: string;
    custom_type_label?: string;
    recurrence_pattern?: string;
    recurrence_end_date?: string;
    user_ids?: number[];
    customer_ids?: number[];
    lead_ids?: number[];
}

// Gantt view types
export interface GanttUser {
    id: number;
    name: string;
    avatar: string | null;
}

export type GanttScale = 'day' | 'week' | 'month';

export type CalendarView = 'month' | 'week' | 'day' | 'gantt';

export interface GanttFilters extends CalendarFilters {
    view?: CalendarView;
}
