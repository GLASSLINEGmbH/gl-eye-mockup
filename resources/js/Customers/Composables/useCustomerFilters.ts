import { router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import { useDebounceFn } from '@vueuse/core';
import { index as customersIndex } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';

export function useCustomerFilters() {
    const filters = reactive({
        search: '',
        customer_type: '',
        industry: '',
        per_page: '25',
        map_color: 'all',
        status: '',
    });

    const debouncedVisit = useDebounceFn(() => {
        router.visit(customersIndex().url, {
            data: filters,
            preserveState: true,
            preserveScroll: true,
            only: ['customers', 'meta'],
        });
    }, 300);

    const visitWithQuery = (params: Record<string, any> = {}) => {
        router.visit(customersIndex().url, {
            data: { ...filters, ...params },
            preserveState: true,
            preserveScroll: true,
            only: ['customers', 'meta'],
        });
    };

    const resetFilters = () => {
        filters.search = '';
        filters.customer_type = '';
        filters.industry = '';
        filters.per_page = '25';
        filters.map_color = 'all';
        filters.status = '';
        visitWithQuery({ page: 1 });
    };

    return {
        filters,
        debouncedVisit,
        visitWithQuery,
        resetFilters,
    };
}

