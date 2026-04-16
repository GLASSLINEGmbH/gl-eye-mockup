<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="t('customers.title')" />

        <div class="flex flex-1 flex-col gap-6">
            <!-- Header -->
            <CustomersHeader :total="stats.total" :countries-count="Object.keys(stats.by_country).length"
                @create="createDialogOpen = true" @export="handleExport" @manage-types="manageTypesDialogOpen = true" />

            <!-- Stats Cards -->
            <CustomersStats :stats="stats" @click-unbekannt="handleUnbekanntClick" />

            <!-- Filters -->
            <CustomersFilters :filters="filters" :available-customer-types="availableCustomerTypes"
                :available-industries="availableIndustries" :view="view as 'table' | 'cards'"
                :debounced-visit="debouncedVisit" :visit-with-query="visitWithQuery"
                @update:view="view = $event as 'table' | 'cards'" />

            <!-- Data Display -->
            <CustomersTable v-if="view === 'table'" :customers="customers.data" :loading="loading"
                :sort-by="sorting.field" :sort-direction="sorting.direction" @sort-change="handleSort"
                @delete="handleDeleteRequest" />
            <CustomerCardGrid v-else :customers="customers.data" :loading="loading" @delete="handleDeleteRequest" @create-visit="handleOpenVisitDialog" @toggle-status="handleToggleStatus" />

            <!-- Pagination -->
            <Card
                class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
                <CardContent class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 text-purple-600 dark:text-purple-400">
                            <FileText class="h-4 w-4" />
                        </div>
                        <p class="text-sm font-medium text-foreground">
                            {{ t('customers.pagination.showing') }} {{ meta.from }} {{ t('customers.pagination.to') }}
                            {{ meta.to }} {{ t('customers.pagination.of') }} {{ meta.total }} {{
                                t('customers.pagination.customers') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <Button variant="outline" size="sm"
                            class="gap-2 transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-50 dark:hover:bg-zinc-800"
                            :disabled="meta.current_page === 1" @click="goToPrev">
                            <ChevronLeft class="h-4 w-4" />
                            {{ t('common.pagination.previous') }}
                        </Button>
                        <div
                            class="flex items-center gap-2 rounded-lg border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 px-4 py-2">
                            <span class="text-sm text-muted-foreground">{{ t('common.pagination.page') }}</span>
                            <span class="text-sm font-bold text-zinc-900 dark:text-white">{{
                                meta.current_page
                            }}</span>
                            <span class="text-sm text-muted-foreground">{{ t('common.pagination.of') }} {{
                                meta.last_page || 1 }}</span>
                        </div>
                        <Button variant="outline" size="sm"
                            class="gap-2 transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-50 dark:hover:bg-zinc-800"
                            :disabled="meta.current_page >= meta.last_page" @click="goToNext">
                            {{ t('common.pagination.next') }}
                            <ChevronRight class="h-4 w-4" />
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Create Customer Dialog -->
            <CreateCustomerDialog :open="createDialogOpen" :customer-types="availableCustomerTypes"
                :industries="availableIndustries" :countries="availableCountries" :payment-terms="availablePaymentTerms"
                :delivery-terms="availableDeliveryTerms" :shipping-methods="availableShippingMethods"
                :shipping-method-descriptions="availableShippingMethodDescriptions"
                :terms-packages="termsPackages"
                :workspace-country-id="workspaceCountryId" @update:open="createDialogOpen = $event"
                @created="handleCustomerCreated" />

            <!-- Delete Customer Dialog -->
            <DeleteCustomerDialog :open="deleteDialogOpen" :customer-name="customerToDelete?.name || ''"
                @update:open="deleteDialogOpen = $event" @confirm="confirmDelete" />

            <!-- Visit Dialog -->
            <CustomerVisitDialog 
                :open="visitDialogOpen" 
                :customer="customerToVisit"
                :industries="availableIndustries"
                :users="users"
                @update:open="visitDialogOpen = $event" 
                @success="visitDialogOpen = false" 
            />
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { FileText, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import CustomersHeader from '@/Customers/Components/CustomersHeader.vue';
import CustomersStats from '@/Customers/Components/CustomersStats.vue';
import CustomersFilters from '@/Customers/Components/CustomersFilters.vue';
import CustomersTable from '@/Customers/Components/CustomersTable.vue';
import CustomerCardGrid from '@/Customers/Components/CustomerCardGrid.vue';
import CreateCustomerDialog from '@/Customers/Components/CreateCustomerDialog.vue';
import DeleteCustomerDialog from '@/Customers/Components/DeleteCustomerDialog.vue';
import CustomerVisitDialog from '@/Customers/Components/CustomerVisitDialog.vue';
import { useCustomerFilters } from '@/Customers/Composables/useCustomerFilters';
import { useCustomers } from '@/Customers/Composables/useCustomers';
import { index as customersIndex, toggleStatus } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import type {
    Customer,
    CustomerType,
    Industry,
    CustomerStats,
    PaginationMeta,
    Country,
    ReferenceDataType,
} from '@/Customers/Types';

const { t } = useI18n();





interface Props {
    customers: {
        data: Customer[];
    };
    meta: PaginationMeta;
    filters: {
        search: string;
        customer_type: string;
        industry: string;
        status: string;
        per_page: string;
        map_color: string;
    };
    availableCustomerTypes: CustomerType[];
    availableIndustries: Industry[];
    availableCountries: Country[];
    availablePaymentTerms: ReferenceDataType[];
    availableDeliveryTerms: ReferenceDataType[];
    availableShippingMethods: ReferenceDataType[];
    availableShippingMethodDescriptions?: ReferenceDataType[];
    users?: { id: number; name: string }[];


    termsPackages: any[];
    stats: CustomerStats;
    workspaceCountryId?: number;
}

const props = defineProps<Props>();

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: t('common.home') },
    { label: t('customers.title'), href: customersIndex().url, title: t('customers.title') },
];

// Load view preference from localStorage, default to 'table'
const STORAGE_KEY = 'customers-view-preference';
const view = ref<'table' | 'cards'>(
    (localStorage.getItem(STORAGE_KEY) as 'table' | 'cards') || 'table'
);

// Watch view changes and persist to localStorage
watch(view, (newView) => {
    localStorage.setItem(STORAGE_KEY, newView);
});

const loading = ref(false);
const createDialogOpen = ref(false);
const manageTypesDialogOpen = ref(false);

const visitDialogOpen = ref(false);
const customerToVisit = ref<Customer | null>(null);

const handleOpenVisitDialog = (customer: Customer) => {
    customerToVisit.value = customer;
    visitDialogOpen.value = true;
};

// Initialize useCustomers for delete dialog
const { deleteDialogOpen, customerToDelete, openDeleteDialog, confirmDelete } = useCustomers();

const sorting = reactive({
    field: 'name',
    direction: 'asc' as 'asc' | 'desc',
});

const { filters, debouncedVisit, visitWithQuery } = useCustomerFilters();

// Initialize filters from props
filters.search = props.filters.search || '';
filters.customer_type = props.filters.customer_type || '';
filters.industry = props.filters.industry || '';

filters.per_page = props.filters.per_page || '25';
filters.map_color = props.filters.map_color || 'all';
filters.status = props.filters.status || '';

const handleSort = (field: string) => {
    if (sorting.field === field) {
        sorting.direction = sorting.direction === 'asc' ? 'desc' : 'asc';
    } else {
        sorting.field = field;
        sorting.direction = 'asc';
    }
    visitWithQuery({ sort: field, direction: sorting.direction });
};

const goToPrev = () => {
    if (props.meta.current_page > 1) {
        visitWithQuery({ page: props.meta.current_page - 1 });
    }
};

const goToNext = () => {
    if (props.meta.current_page < props.meta.last_page) {
        visitWithQuery({ page: props.meta.current_page + 1 });
    }
};

const handleExport = () => {
    // TODO: Implement export functionality
    console.log('Export customers');
};

const handleUnbekanntClick = () => {
    // TODO: Open assign type modal
    console.log('Open assign type modal');
};

const handleDeleteRequest = (customer: Customer) => {
    openDeleteDialog(customer.id, customer.display_name);
};

const handleToggleStatus = (customer: Customer) => {
    const route = toggleStatus(customer.id);
    router.post(route.url, {}, {
        preserveScroll: true,
    });
};

const handleCustomerCreated = () => {
    createDialogOpen.value = false;
    visitWithQuery({});
};

// Automatic AI Copilot Trigger for Empty Searches
let lastEmptySearch = '';

watch(() => props.customers.data, (newData) => {
    const term = props.filters.search?.trim() || '';
    if (newData.length === 0 && term.length >= 3 && term !== lastEmptySearch) {
        lastEmptySearch = term;
        
        // Dispatch to AI
        const promptText = `Ich habe gerade in meiner lokalen Kundenliste nach "${term}" gesucht, aber 0 Treffer erhalten. Bitte nutze dein 'query_database' Tool um global (ohne Gebiets-Einschränkungen) in der 'customers' Tabelle nach Firmennamen oder Namen zu suchen, die "${term}" enthalten. Wenn du einen Treffer findest, sag mir freundlich: "Ich sehe du suchst nach ${term}. Dieser Kunde ist bereits im System, gehört aber zum Gebiet XYZ / wird von Mitarbeiter XYZ betreut." Wenn du nichts findest, sag mir, dass er auch global nicht existiert.`;
        
        window.setTimeout(() => {
            window.dispatchEvent(new CustomEvent('ai-trigger-hidden-prompt', {
                detail: { prompt: promptText }
            }));
        }, 1500); // Small delay to let the user see the empty state first
    }
}, { immediate: true });

</script>
