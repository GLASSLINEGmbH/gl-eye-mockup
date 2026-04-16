<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import type { Lead } from '@/Leads/Types/Lead';
import LeadList from '@/Leads/Components/LeadList.vue';
import LeadFilters from '@/Leads/Components/LeadFilters.vue';
import LeadsDashboard from '@/Leads/Components/LeadsDashboard.vue';
import ImportLeadsDialog from '@/Leads/Components/ImportLeadsDialog.vue';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Input } from '@/shared/components/ui/input';
import MultiSelect from '@/shared/components/ui/multi-select/MultiSelect.vue';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/shared/components/ui/tooltip';
import { Filter, Users, Search, X, Sparkles, Clock, User, FileText, ChevronLeft, ChevronRight, UserPlus } from 'lucide-vue-next';
import { index as leadsIndex } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';
import { router } from '@inertiajs/vue3';

const { t } = useI18n();

interface LeadFilter {
    search?: string;
    status?: string | string[];
    priority?: string | string[];
    region?: string | string[];
    state?: string | string[];
    country?: string | string[];
    dateFrom?: string;
    dateTo?: string;
    assigned_to_user_id?: number | string | (number | string)[]; // Standardized key from controller
    sort?: string;
    direction?: 'asc' | 'desc';
    [key: string]: any;
}

interface LeadStats {
    total: number;
    new: number;
    in_bearbeitung: number;
    interesse: number;
    konvertiert: number;
    kein_interesse: number;
    very_high_priority: number;
    high_priority: number;
    medium_priority: number;
    low_priority: number;
    blocked: number;
    existing_customers: number;
}

interface Props {
    leads: {
        data: Lead[];
        links: any[];
        meta: any;
    };
    filters?: LeadFilter;
    stats?: LeadStats;
    pagination?: {
        total: number;
        current_page: number;
        per_page: number;
        last_page: number;
        has_more_pages: boolean;
    };
    dashboard_data?: {
        activities?: any[];
        import_history?: any[];
        import_stats?: any;
    };
    countries?: { code: string; name: string }[];
    regions?: string[];
    states?: string[];
    statuses?: any[];
    priorities?: any[];
    users?: { id: number; name: string }[];
    permissions?: {
        can_manage_leads: boolean;
        can_view_all_leads: boolean;
    };
}

const props = defineProps<Props>();

const showFilters = ref(false);
const activeTab = ref('list');

// Quick Filters State
const quickFilters = ref<LeadFilter>({ ...props.filters });

// Sync props.filters to quickFilters
watch(() => props.filters, (newFilters) => {
    quickFilters.value = { ...newFilters };
}, { deep: true });

// Debounce helper for search
let timeout: ReturnType<typeof setTimeout>;
const debouncedApply = (ms = 300) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        applyFilters();
    }, ms);
};

const applyFilters = () => {
    const filtersToApply = { ...quickFilters.value };
    // Remove "ALL" or empty strings or empty arrays
    Object.keys(filtersToApply).forEach(key => {
        const val = filtersToApply[key];
        if (val === 'ALL' || val === '' || (Array.isArray(val) && val.length === 0)) {
            delete filtersToApply[key];
        }
    });
    
    // Ensure assigned_to_user_id is set to current user if restricted
    if (!props.permissions?.can_view_all_leads && props.users) {
        // Find current user in users list or infer ID (though we only have name/id list)
        // Ideally we shouldn't even show the filter, but if we do, it should be locked.
        // For now, let's rely on backend filtering and just hide/disable the filter in template.
    }

    router.get(leadsIndex().url, filtersToApply, { 
        preserveState: true, 
        replace: true,
        preserveScroll: true 
    });
};

const handleApplyFilters = (newFilters: Partial<LeadFilter>) => {
    // Merge extended filters with current quick filters
    quickFilters.value = { ...quickFilters.value, ...newFilters };
    applyFilters();
};

const handleClearFilters = () => {
    quickFilters.value = {};
    router.get(leadsIndex().url, {}, { preserveState: true, replace: true });
};

const handleSortChange = ({ sort, direction }: { sort: string; direction: 'asc' | 'desc' }) => {
    quickFilters.value.sort = sort;
    quickFilters.value.direction = direction;
    applyFilters();
};

const goToPrev = () => {
    if (props.pagination && props.pagination.current_page > 1) {
        router.get(leadsIndex().url, { 
            ...props.filters,
            page: props.pagination.current_page - 1 
        }, { preserveState: true });
    }
};

const goToNext = () => {
    if (props.pagination && props.pagination.current_page < props.pagination.last_page) {
        router.get(leadsIndex().url, { 
            ...props.filters,
            page: props.pagination.current_page + 1 
        }, { preserveState: true });
    }
};

const canGoPrev = computed(() => {
    return props.pagination ? props.pagination.current_page > 1 : false;
});

const canGoNext = computed(() => {
    return props.pagination ? props.pagination.current_page < props.pagination.last_page : false;
});
</script>

<template>

    <Head :title="t('leads.title', 'Leads')" />

    <AppLayout>
        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
    <!-- Rich Header with Blue Accents -->
    <header class="relative rounded-3xl border border-zinc-200 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-6 lg:p-8 shadow-sm">
        <!-- Background Glows -->
        <div class="absolute inset-0 overflow-hidden rounded-3xl pointer-events-none">
            <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl transition-all duration-1000 group-hover:bg-blue-500/20"></div>
            <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-blue-500/5 blur-3xl transition-all duration-1000 group-hover:bg-blue-500/10"></div>
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-4">
                <div class="flex items-center gap-5">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 shadow-xl shadow-blue-500/10 ring-1 ring-blue-500/20 transition-transform duration-500 hover:scale-110">
                        <UserPlus class="h-8 w-8" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2 text-[10px] font-bold tracking-[0.2em] text-zinc-500 dark:text-zinc-400 uppercase">
                            <span class="inline-block w-2 h-px bg-blue-500"></span>
                            {{ t('leads.title', 'LEADS') }}
                        </div>
                        <h1 class="text-3xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-5xl">
                            {{ t('leads.subtitle', 'Übersicht') }}
                        </h1>
                    </div>
                </div>

                <p class="max-w-2xl text-base font-medium text-zinc-500 dark:text-zinc-400 leading-relaxed">
                    {{ t('leads.description', 'Verwalten Sie alle Leads, deren Status und Pipeline-Fortschritt an einem Ort.') }}
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <Badge variant="outline" class="gap-1.5 rounded-xl border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 px-4 py-2 text-xs font-bold shadow-sm backdrop-blur-md">
                        <Sparkles class="h-3.5 w-3.5 text-blue-500" />
                        <span class="text-zinc-900 dark:text-white">{{ stats?.total || 0 }}</span>
                        {{ t('leads.stats.total', 'Gesamt') }}
                    </Badge>
                    
                    <Badge v-if="stats?.new" variant="outline" class="gap-1.5 rounded-xl border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-800/50 text-zinc-600 dark:text-zinc-400 px-4 py-2 text-xs font-bold shadow-sm backdrop-blur-md">
                        <Clock class="h-3.5 w-3.5 text-blue-500" />
                        <span class="text-zinc-900 dark:text-white">{{ stats.new }}</span>
                        {{ t('leads.stats.new', 'Neu') }}
                    </Badge>
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <TooltipProvider v-if="permissions?.can_view_all_leads">
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <span tabindex="0"> <!-- Wrapper to ensure tooltip works on disabled element -->
                                <Button variant="outline" disabled
                                    class="h-12 px-6 gap-2 bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-400 dark:text-zinc-600 cursor-not-allowed opacity-50 rounded-2xl font-bold shadow-sm backdrop-blur-md">
                                    <User class="h-4 w-4" />
                                    {{ t('leads.actions.my_leads', 'Meine Leads') }}
                                </Button>
                            </span>
                        </TooltipTrigger>
                        <TooltipContent class="max-w-xs text-center">
                            <p>{{ t('leads.actions.my_leads_tooltip', 'Diese Funktion ist erst verfügbar, nachdem alle Ansprechpartner vollständig eingepflegt und der Kundenabgleich abgeschlossen wurde.') }}</p>
                        </TooltipContent>
                    </Tooltip>
                </TooltipProvider>
            </div>
        </div>
    </header>

            <!-- Tabs -->
            <Tabs v-model="activeTab" class="w-full">
                <TabsList
                    class="bg-zinc-100 dark:bg-zinc-800/50 border border-zinc-200 dark:border-white/10 mb-6 w-auto inline-flex h-10 items-center justify-center rounded-md p-1 text-muted-foreground">
                    <TabsTrigger value="list"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm">
                        {{ t('leads.tabs.list', 'Liste') }}
                    </TabsTrigger>
                    <TabsTrigger v-if="permissions?.can_view_all_leads" value="dashboard"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm">
                        {{ t('leads.tabs.dashboard', 'Dashboard') }}
                    </TabsTrigger>
                </TabsList>

                <TabsContent value="list" class="space-y-6">
                    <!-- Quick Filter Bar -->
                    <div class="flex flex-col space-y-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Search -->
                            <div class="relative w-full md:w-64">
                                <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                                <Input v-model="quickFilters.search" @input="debouncedApply()" 
                                    :placeholder="t('leads.filters.search_placeholder', 'Suchen...')" 
                                    class="pl-9 bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10" />
                            </div>

                            <!-- Status -->
                            <MultiSelect 
                                :options="statuses?.map(s => ({ label: s.label, value: s.value })) || []"
                                :model-value="Array.isArray(quickFilters.status) ? quickFilters.status : (quickFilters.status ? [quickFilters.status as string] : [])"
                                @update:model-value="(val) => { quickFilters.status = val as string[]; applyFilters(); }"
                                :placeholder="t('leads.filters.status', 'Status')"
                                :label="t('leads.filters.status', 'Status')"
                                class="w-[160px]"
                            />

                            <!-- Priority -->
                            <MultiSelect 
                                :options="priorities?.map(p => ({ label: p.label, value: p.value })) || []"
                                :model-value="Array.isArray(quickFilters.priority) ? quickFilters.priority : (quickFilters.priority ? [quickFilters.priority as string] : [])"
                                @update:model-value="(val) => { quickFilters.priority = val as string[]; applyFilters(); }"
                                :placeholder="t('leads.filters.priority', 'Priorität')"
                                :label="t('leads.filters.priority', 'Priorität')"
                                class="w-[160px]"
                            />

                            <!-- Country -->
                            <MultiSelect 
                                v-if="countries && countries.length > 0"
                                :options="countries.map(c => ({ label: c.name, value: c.code }))"
                                :model-value="Array.isArray(quickFilters.country) ? quickFilters.country : (quickFilters.country ? [quickFilters.country as string] : [])"
                                @update:model-value="(val) => { quickFilters.country = val as string[]; applyFilters(); }"
                                :placeholder="t('leads.filters.country', 'Land')"
                                :label="t('leads.filters.country', 'Land')"
                                class="w-[140px]"
                            />

                            <!-- Region -->
                            <MultiSelect 
                                v-if="regions && regions.length > 0"
                                :options="regions.map(r => ({ label: r, value: r }))"
                                :model-value="Array.isArray(quickFilters.region) ? quickFilters.region : (quickFilters.region ? [quickFilters.region as string] : [])"
                                @update:model-value="(val) => { quickFilters.region = val as string[]; applyFilters(); }"
                                :placeholder="t('leads.filters.region', 'Region')"
                                :label="t('leads.filters.region', 'Region')"
                                class="w-[160px]"
                            />

                            <!-- State -->
                            <MultiSelect 
                                v-if="states && states.length > 0"
                                :options="states.map(s => ({ label: s, value: s }))"
                                :model-value="Array.isArray(quickFilters.state) ? quickFilters.state : (quickFilters.state ? [quickFilters.state as string] : [])"
                                @update:model-value="(val) => { quickFilters.state = val as string[]; applyFilters(); }"
                                :placeholder="t('leads.filters.state', 'Bundesland')"
                                :label="t('leads.filters.state', 'Bundesland')"
                                class="w-[160px]"
                            />

                            <!-- Assigned User (Only for those who can view all) -->
                            <MultiSelect 
                                v-if="permissions?.can_view_all_leads && users && users.length > 0"
                                :options="[
                                    { label: 'Nicht zugewiesen (Alle)', value: 'unassigned' },
                                    { label: '↳ Keine Firmendaten', value: 'unassigned_no_company' },
                                    { label: '↳ Kein Bundesland', value: 'unassigned_no_region' },
                                    { label: '↳ Region unbekannt', value: 'unassigned_region_mismatch' },
                                    { label: '↳ Verwaiste Region', value: 'unassigned_orphaned_region' },
                                    { label: '↳ Gültig aber nicht zugewiesen', value: 'unassigned_valid' },
                                    ...users.map(u => ({ label: u.name, value: String(u.id) }))
                                ]"
                                :model-value="Array.isArray(quickFilters.assigned_to_user_id) ? quickFilters.assigned_to_user_id.map(String) : (quickFilters.assigned_to_user_id ? [String(quickFilters.assigned_to_user_id)] : [])"
                                @update:model-value="(val) => { quickFilters.assigned_to_user_id = val; applyFilters(); }"
                                :placeholder="t('leads.filters.assigned_to', 'Zuständiger')"
                                :label="t('leads.filters.assigned_to', 'Zuständiger')"
                                class="w-[160px]"
                            />

                            <!-- Extended Filter Toggle -->
                            <div class="flex-1 flex justify-end">
                                <Button variant="outline" size="sm" @click="showFilters = !showFilters" :class="[
                                    'bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300',
                                    showFilters ? 'bg-zinc-100 dark:bg-white/10' : ''
                                ]">
                                    <Filter class="mr-2 h-4 w-4" />
                                    {{ showFilters ? t('leads.filters.hide', 'Filter ausblenden') : t('leads.filters.extended', 'Erweiterte Filter') }}
                                </Button>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <LeadFilters v-if="showFilters" :filters="filters || {}" :statuses="statuses || []" :priorities="priorities || []" :users="users" :permissions="permissions" @apply="handleApplyFilters" @clear="handleClearFilters" />

                    <!-- Leads List -->
                    <LeadList 
                        :leads="leads.data" 
                        :pagination="pagination" 
                        :permissions="permissions" 
                        :users="users"
                        :sortBy="(typeof filters?.sort === 'string' ? filters.sort : 'priority')"
                        :direction="filters?.direction as 'asc' | 'desc' || 'desc'"
                        @sort-change="handleSortChange"
                    />

                    <!-- Pagination -->
                    <!-- Pagination -->
                    <Card v-if="pagination && pagination.last_page > 1"
                        class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
                        <CardContent class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 text-purple-600 dark:text-purple-400">
                                    <FileText class="h-4 w-4" />
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <p class="text-sm font-medium text-foreground">
                                        Zeige {{ (pagination.current_page - 1) * pagination.per_page + 1 }}-{{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} von {{ pagination.total }} Leads
                                    </p>
                                    <p v-if="Object.keys(filters || {}).length > 0" class="text-xs font-semibold text-purple-600 dark:text-purple-400">
                                        {{ pagination.total }} {{ pagination.total === 1 ? 'Lead' : 'Leads' }} gefiltert
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <Button variant="outline" size="sm"
                                    class="gap-2 transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-50 dark:hover:bg-zinc-800"
                                    :disabled="!canGoPrev" @click="goToPrev">
                                    <ChevronLeft class="h-4 w-4" />
                                    {{ t('common.pagination.previous', 'Zurück') }}
                                </Button>
                                <div
                                    class="flex items-center gap-2 rounded-lg border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 px-4 py-2">
                                    <span class="text-sm text-muted-foreground">{{ t('common.pagination.page', 'Seite') }}</span>
                                    <span class="text-sm font-bold text-zinc-900 dark:text-white">{{
                                        pagination.current_page
                                        }}</span>
                                    <span class="text-sm text-muted-foreground">{{ t('common.pagination.of', 'von') }} {{
                                        pagination.last_page || 1 }}</span>
                                </div>
                                <Button variant="outline" size="sm"
                                    class="gap-2 transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-50 dark:hover:bg-zinc-800"
                                    :disabled="!canGoNext" @click="goToNext">
                                    {{ t('common.pagination.next', 'Weiter') }}
                                    <ChevronRight class="h-4 w-4" />
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Dashboard Tab -->
                <TabsContent value="dashboard"
                    class="transition-all duration-300 data-[state=active]:animate-in data-[state=active]:fade-in data-[state=active]:slide-in-from-bottom-2">
                    <LeadsDashboard :stats="stats" :dashboard_data="dashboard_data" :permissions="permissions" />
                </TabsContent>
            </Tabs>
        </div>

    </AppLayout>
</template>
