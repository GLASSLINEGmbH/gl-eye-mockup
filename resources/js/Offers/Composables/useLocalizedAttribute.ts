import { useLocale } from '@/shared/composables/useLocale';

/**
 * Composable for handling localized attribute labels.
 * Useful when the backend sends translation objects (e.g. {de: 'Name', en: 'Name'}) 
 * instead of simple strings.
 */
export function useLocalizedAttribute() {
    const { currentLocale } = useLocale();

    /**
     * Localize a label that might be a string or a translation object.
     * Handles both flat translations { de: 'Test' } and nested { de: { name: 'Test' } }
     */
    function localizeLabel(label: string | Record<string, string> | any): string {
        if (!label) return '';

        // If it's a translation object (Standard case)
        if (typeof label === 'object') {
            const locale = currentLocale.value || 'de';

            // Helper to extract value (handles both 'Test' and { name: 'Test' })
            const extractValue = (val: any): string => {
                if (typeof val === 'string') return val;
                if (typeof val === 'object' && val !== null) {
                    // Nested structure like { name: 'Test' }
                    return val.name || val.label || Object.values(val)[0] || '';
                }
                return String(val || '');
            };

            // 1. Try current locale
            if (label[locale]) return extractValue(label[locale]);

            // 2. Try 'de' (Project primary fallback)
            if (label['de']) return extractValue(label['de']);

            // 3. Try 'en' (Universal fallback)
            if (label['en']) return extractValue(label['en']);

            // 4. Return first available value
            const values = Object.values(label);
            if (values.length > 0) return extractValue(values[0]);

            return '';
        }

        // If string, check if it's a JSON string (Edge case)
        if (typeof label === 'string') {
            if (label.trim().startsWith('{') && label.includes('"de":')) {
                try {
                    const parsed = JSON.parse(label);
                    return localizeLabel(parsed); // Recurse with object
                } catch (e) {
                    // Not valid JSON, return as is
                    return label;
                }
            }
        }

        return String(label);
    }

    return {
        localizeLabel
    };
}

