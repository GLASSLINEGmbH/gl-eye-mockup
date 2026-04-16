import { ref, watch, Ref } from 'vue';
import { router } from '@inertiajs/vue3';
import type { DateRange } from '../Types';

export function useAnalytics(domain: string, dateRange: Ref<DateRange>) {
    const data = ref<any>(null);
    const loading = ref(false);
    const error = ref<Error | null>(null);

    const fetchAnalytics = async () => {
        loading.value = true;
        error.value = null;

        try {
            // Use Inertia's router to fetch data
            await router.get(
                `/dashboard/${domain}`,
                {
                    start: dateRange.value.start,
                    end: dateRange.value.end,
                    preset: dateRange.value.preset,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    only: ['analyticsData'],
                    onSuccess: (page) => {
                        data.value = (page.props as any).analyticsData;
                    },
                    onError: (errors) => {
                        error.value = new Error(Object.values(errors).join(', '));
                    },
                    onFinish: () => {
                        loading.value = false;
                    },
                }
            );
        } catch (e) {
            error.value = e as Error;
            loading.value = false;
        }
    };

    // Watch date range changes and refetch
    watch(dateRange, fetchAnalytics, { deep: true });

    return {
        data,
        loading,
        error,
        refresh: fetchAnalytics,
    };
}

