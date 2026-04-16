export interface ErrorLog {
    id: number;
    severity: ErrorLogSeverity;
    status: ErrorLogStatus;
    message: string;
    exceptionClass: string | null;
    file: string | null;
    line: number | null;
    stackTrace: string | null;
    context: Record<string, unknown> | null;
    url: string | null;
    method: string | null;
    userId: number | null;
    userName: string | null;
    userAgent: string | null;
    ipAddress: string | null;
    workspaceId: number | null;
    resolvedBy: number | null;
    resolverName: string | null;
    resolvedAt: string | null;
    notes: string | null;
    fingerprint: string;
    occurrences: number;
    lastOccurrenceAt: string;
    createdAt: string;
    updatedAt: string;
    // Display fields
    location: string;
    shortFile: string;
    isCritical: boolean;
    severityColor: string;
    statusColor: string;
    statusLabel: string;
}

export type ErrorLogSeverity =
    | 'emergency'
    | 'alert'
    | 'critical'
    | 'error'
    | 'warning'
    | 'notice'
    | 'info'
    | 'debug';

export type ErrorLogStatus =
    | 'new'
    | 'acknowledged'
    | 'in_progress'
    | 'resolved'
    | 'ignored';

export interface ErrorLogStatistics {
    total: number;
    bySeverity: Record<string, number>;
    byStatus: Record<string, number>;
    today: number;
    thisWeek: number;
    thisMonth: number;
    resolutionRate: number;
    topRecurring: TopRecurringError[];
    byHour: Record<string, number>;
    openCount: number;
    criticalCount: number;
}

export interface TopRecurringError {
    id: number;
    message: string;
    occurrences: number;
    severity: string;
}

export interface SelectOption {
    value: string;
    label: string;
    color: string;
}

export interface ErrorLogFilters {
    severity?: string | string[];
    status?: string | string[];
    user_id?: number;
    search?: string;
    date_from?: string;
    date_to?: string;
    sort_by?: string;
    sort_order?: 'asc' | 'desc';
    per_page?: number;
}
