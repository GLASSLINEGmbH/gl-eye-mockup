
/**
 * Date manipulation and ISO formatting utilities.
 */

/**
 * Format a date to YYYY-MM-DD for API and input compatibility.
 */
export function formatDateISO(date: Date = new Date()): string {
    return date.toISOString().split('T')[0];
}

/**
 * Format a date to YYYY-MM-DDTHH:mm for datetime-local inputs, respecting local timezone.
 */
export function formatDateTimeISO(date: Date = new Date()): string {
    const tzOffset = date.getTimezoneOffset() * 60000; // offset in milliseconds
    const localISOTime = (new Date(date.getTime() - tzOffset)).toISOString().slice(0, 16);
    return localISOTime;
}

/**
 * Get start and end dates for common analytics presets.
 */
export function getDateRange(preset: string): { start: string; end: string } {
    const end = new Date();
    const start = new Date();

    const days = parseInt(preset, 10);
    if (!isNaN(days)) {
        start.setDate(end.getDate() - days);
    }

    return {
        start: formatDateISO(start),
        end: formatDateISO(end)
    };
}

/**
 * Safe date parser for string inputs.
 */
export function parseDate(dateStr: string | null | undefined): Date | null {
    if (!dateStr) return null;
    const d = new Date(dateStr);
    return isNaN(d.getTime()) ? null : d;
}

