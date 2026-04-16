export interface LeadCompany {
    id: number;
    name: string;
    fingerprint?: string;
    street?: string;
    city?: string;
    zip?: string;
    country?: string;
    website?: string;
    is_customer: boolean;
    is_favorite: boolean;
    matched_customer_id?: number;
}

export interface Lead {
    id: number;
    workspace_id: number;
    company_id: number;
    company?: LeadCompany;
    company_name?: string; // Added from original
    company_zip?: string; // Added from original
    company_city?: string; // Added from original
    company_state?: string; // Added from original
    company_country_code?: string; // Added from original
    company_is_customer?: boolean; // Added from original
    region?: string; // Added from original
    contact_name?: string;
    email?: string;
    phone?: string;
    website?: string; // Added from original
    status: string;
    priority: string;
    status_label?: string;
    priority_label?: string;
    status_color?: string;
    priority_color?: string;
    assigned_to_user_id?: number;
    assigned_to?: {
        id: number;
        name: string;
        avatar_url?: string;
    };
    assigned_users?: Array<{ // Added from original
        id: number;
        name: string;
        last_name?: string;
    }>;
    is_blocked?: boolean; // Added from original
    has_reminders?: boolean; // Added from original
    reminders?: Array<{ // Added from original
        id: number;
        title: string;
        remind_at: string;
    }>;
    upcoming_reminders?: Array<any>; // Added from original
    matched_customer_id?: number; // Added from original
    imported_at?: string; // Added from original
    total_visits?: number;
    total_duration_seconds?: number;
    session_last_activity_at?: string; // Added from original
    activities?: Array<any>; // Added from original
    created_at?: string;
    updated_at?: string;
    notes?: string;
}

export type LeadStatus = 'new' | 'in_progress' | 'interested' | 'converted' | 'no_interest';
export type LeadPriority = 'low' | 'medium' | 'high' | 'very_high';

// Filter interface for LeadFilters component
export interface LeadFilter {
    search?: string;
    status?: string | string[];
    priority?: string | string[];
    region?: string | string[];
    state?: string | string[];
    country?: string | string[];
    dateFrom?: string;
    dateTo?: string;
    ownerIds?: number[] | string[];
    assigned_to_user_id?: number | string | (number | string)[];
    hasReminders?: boolean;
    isBlocked?: boolean;
    minClicks?: number;
    maxClicks?: number;
    minDuration?: number;
    maxDuration?: number;
}

// Stats interface
export interface LeadStats {
    total: number;
    new: number;
    in_bearbeitung: number;
    interesse: number;
    konvertiert: number;
    kein_interesse: number;
    very_high_priority: number;
    high_priority: number;
    medium_priority: number;
    low_priority: number;
    blocked: number;
    existing_customers: number;
}

