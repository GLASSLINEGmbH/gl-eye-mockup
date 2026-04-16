import { router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { computed, reactive, ref, watch } from 'vue';
import type { ContactPartner } from '../Types';

export interface ContactPartnersPageProps {
    contactPartners: {
        data: ContactPartner[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
    };
    filters: {
        search: string;
        per_page: number;
        sort_by: string;
        sort_direction: 'asc' | 'desc';
    };
    can: {
        create: boolean;
        manage: boolean;
        update?: boolean;
        delete?: boolean;
    };
}

export function useContactPartnersTable(props: ContactPartnersPageProps) {
    const localFilters = reactive({
        search: props.filters.search || '',
        perPage: String(props.filters.per_page || 25),
    });

    const sorting = reactive({
        field: props.filters.sort_by || 'name',
        direction: (props.filters.sort_direction || 'asc') as 'asc' | 'desc',
    });

    const loading = ref(false);

    const meta = computed(() => ({
        page: props.contactPartners.current_page,
        total_pages: props.contactPartners.last_page,
        total: props.contactPartners.total,
        from: props.contactPartners.from,
        to: props.contactPartners.to,
        per_page: props.contactPartners.per_page,
    }));

    const partners = computed(() => props.contactPartners.data);

    const canGoPrev = computed(() => meta.value.page > 1);
    const canGoNext = computed(() => meta.value.page < meta.value.total_pages);

    const buildQuery = (
        overrides: Partial<{ page: number; per_page: number }> = {},
    ) => {
        const perPage = overrides.per_page ?? Number(localFilters.perPage);
        const data: Record<string, string | number | undefined> = {
            search: localFilters.search.trim() || undefined,
            page: overrides.page ?? meta.value.page,
            per_page: perPage,
            sort_by: sorting.field,
            sort_direction: sorting.direction,
        };

        return Object.fromEntries(
            Object.entries(data).filter(
                ([, value]) =>
                    value !== undefined && value !== null && value !== '',
            ),
        ) as Record<string, string | number>;
    };

    const visitWithQuery = (
        overrides: Partial<{ page: number; per_page: number }> = {},
    ) => {
        router.visit('/contact-partners', {
            data: buildQuery(overrides),
            preserveScroll: true,
            preserveState: true,
            replace: true,
            only: ['contactPartners', 'filters'],
        });
    };

    const debouncedSearch = useDebounceFn(() => {
        visitWithQuery({ page: 1 });
    }, 500);

    watch(
        () => localFilters.search,
        () => {
            debouncedSearch();
        },
    );

    watch(
        () => localFilters.perPage,
        (value) => {
            visitWithQuery({
                page: 1,
                per_page: Number(value),
            });
        },
    );

    const goToPrev = () => {
        if (!canGoPrev.value) return;
        visitWithQuery({ page: meta.value.page - 1 });
    };

    const goToNext = () => {
        if (!canGoNext.value) return;
        visitWithQuery({ page: meta.value.page + 1 });
    };

    const handleSort = (column: string) => {
        if (sorting.field === column) {
            sorting.direction = sorting.direction === 'asc' ? 'desc' : 'asc';
        } else {
            sorting.field = column;
            sorting.direction = column === 'name' ? 'asc' : 'desc';
        }

        visitWithQuery({ page: 1 });
    };

    // Sync with router events for loading state
    router.on('start', () => {
        loading.value = true;
    });
    router.on('finish', () => {
        loading.value = false;
    });

    return {
        localFilters,
        sorting,
        loading,
        meta,
        partners,
        canGoPrev,
        canGoNext,
        handleSort,
        goToPrev,
        goToNext,
    };
}



