/**
 * Utility functions for offer formatting.
 */

/**
 * Format Unit of Measure
 */
export function formatUom(uom: any, short = false, spaced = false): string {
    if (!uom) return '';
    const code = typeof uom === 'string' ? uom : uom.code || '';

    // Mapping for known UOMs if needed, or just return code
    const display = code;

    return display;
}
