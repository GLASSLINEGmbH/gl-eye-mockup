export interface LeadUser {
    id: number;
    name: string;
    email?: string;
    avatar_url?: string;
}

export interface LeadNote {
    id: number;
    note: string;
    created_at: string;
    user?: LeadUser;
}

export interface LeadReminder {
    id: number;
    title: string;
    note?: string;
    remind_at: string;
    notify_before_minutes: number;
    is_completed: boolean;
    user?: LeadUser;
}

export interface LeadFile {
    id: number;
    title: string;
    filename: string;
    path: string;
    created_at: string;
    user?: LeadUser;
}

export interface LeadInteraction {
    called: boolean;
    emailed: boolean;
}

export interface LeadActivity {
    id: number;
    type: string;
    metadata?: Record<string, any> | null;
    old_value?: string;
    new_value?: string;
    created_at: string;
    user?: LeadUser;
}

export interface LeadSession {
    id: number;
    session_guid?: string;
    started_at?: string;
    last_activity_at?: string;
    duration_seconds: number;
    clicks: number;
    referer_url?: string;
    campaign?: string;
    language?: string;
}

export interface LeadVisit {
    id: number;
    url?: string;
    page_title?: string;
    referer_url?: string;
    referer_medium?: string;
    referer_source?: string;
    session_guid?: string;
    started_at?: string;
    duration_seconds: number;
}

export interface LeadMetrics {
    total_sessions: number;
    total_visits: number;
    total_duration_formatted: string;
}

export interface LeadData {
    id: number;
    workspace_id: number;
    company_id: number;
    company_name?: string;
    website?: string;
    contact_name?: string;
    contact_email?: string;
    contact_phone?: string;
    status: string;
    priority: string;
    is_blocked: boolean;
    block_reason?: string;
    company?: {
        name: string;
        website?: string;
        zip?: string;
        city?: string;
        country_code?: string;
        is_customer?: boolean;
        matched_customer_id?: number;
    };
    notes?: LeadNote[];
    reminders?: LeadReminder[];
    files?: LeadFile[];
    interaction?: LeadInteraction;
    assigned_users?: LeadUser[];
    created_at?: string;
}

