
/**
 * Global formatting utilities for numbers, currencies, and dates.
 */

/**
 * Format a number with German locale convention.
 */
export function formatNumber(
    value: number | string | null | undefined,
    decimals: number = 2
): string {
    if (value == null || value === '') return '0,00';

    const num = typeof value === 'string' ? Number(value) : value;
    if (isNaN(num)) return '0,00';

    return new Intl.NumberFormat('de-DE', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(num);
}

/**
 * Format currency with German locale and space before symbol.
 */
export function formatCurrency(
    amount: number | string | null | undefined,
    currencySymbol: string = '€'
): string {
    return `${formatNumber(amount)} ${currencySymbol}`;
}

/**
 * Format date strings into regional German format.
 */
export function formatDate(
    date: string | Date | null | undefined,
    options: Intl.DateTimeFormatOptions = {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    }
): string {
    if (!date) return '—';

    const d = typeof date === 'string' ? new Date(date) : date;
    if (isNaN(d.getTime())) return '—';

    return d.toLocaleDateString('de-DE', options);
}

/**
 * Format date and time into regional German format.
 */
export function formatDateTime(
    date: string | Date | null | undefined
): string {
    return formatDate(date, {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
    });
}

/**
 * Format a number as percentage.
 */
export function formatPercentage(
    value: number | string | null | undefined,
    decimals: number = 1
): string {
    return `${formatNumber(value, decimals)}%`;
}

/**
 * Format a date string as a human-readable relative time.
 */
export function formatRelative(dateStr: string | null | undefined): string {
    if (!dateStr) return '—';
    const date = new Date(dateStr);
    if (isNaN(date.getTime())) return '—';
    const now = new Date();
    const diffMs = now.getTime() - date.getTime();
    const diffDays = Math.floor(diffMs / 86400000);
    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)}w ago`;
    return formatDate(dateStr);
}
