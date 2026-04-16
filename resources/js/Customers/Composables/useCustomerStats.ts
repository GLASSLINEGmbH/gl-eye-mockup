import { computed } from 'vue';
import type { CustomerStats } from '../Types';

export function useCustomerStats(stats: CustomerStats) {
    const totalCustomers = computed(() => stats.total);

    const customersByType = computed(() => {
        return Object.entries(stats.by_type).map(([type, count]) => ({
            type,
            count,
        }));
    });

    const customersByIndustry = computed(() => {
        return Object.entries(stats.by_industry).map(([industry, count]) => ({
            industry,
            count,
        }));
    });

    const customersByCountry = computed(() => {
        return Object.entries(stats.by_country).map(([country, count]) => ({
            country,
            count,
        }));
    });

    const unbekanntCount = computed(() => {
        return stats.by_type['unbekannt'] || stats.by_type[''] || 0;
    });

    return {
        totalCustomers,
        customersByType,
        customersByIndustry,
        customersByCountry,
        unbekanntCount,
    };
}

