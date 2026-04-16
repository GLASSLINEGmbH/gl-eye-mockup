import { ref, computed } from 'vue';
import type { DateRange } from '../Types';
import { getDateRange, formatDateISO } from '@/shared/lib/dateUtils';

export function useDateRange(initialPreset: '7' | '30' | '90' | '180' | 'custom' = '7') {
    const initialRange = initialPreset === 'custom'
        ? { start: formatDateISO(), end: formatDateISO() }
        : getDateRange(initialPreset);

    const dateRange = ref<DateRange>({
        start: initialRange.start,
        end: initialRange.end,
        preset: initialPreset,
    });

    function setPreset(preset: '7' | '30' | '90' | '180') {
        const { start, end } = getDateRange(preset);
        dateRange.value = {
            start,
            end,
            preset,
        };
    }

    function setCustomRange(start: string, end: string) {
        dateRange.value = {
            start,
            end,
            preset: 'custom',
        };
    }

    const isCustom = computed(() => dateRange.value.preset === 'custom');

    return {
        dateRange,
        setPreset,
        setCustomRange,
        isCustom,
    };
}
