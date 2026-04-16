<script setup lang="ts">
import { computed, ref, watch, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

import { Button } from '@/shared/components/ui/button';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { router, usePage } from '@inertiajs/vue3';
import type { PageProps } from '@inertiajs/core';
import {
    TrendingUp,
    BarChart3,
    Users,
    Activity as ActivityIcon,
    RefreshCw,
    Search,
    Upload,
} from 'lucide-vue-next';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/shared/components/ui/tooltip';
import apiClient from '@/shared/lib/apiClient';
import { useI18n } from 'vue-i18n';

// Dashboard sub-components
import DashboardStats from './dashboard/DashboardStats.vue';
import DashboardImportStats from './dashboard/DashboardImportStats.vue';
import DashboardCharts from './dashboard/DashboardCharts.vue';
import DashboardContactPartners from './dashboard/DashboardContactPartners.vue';
import DashboardActivityFeed from './dashboard/DashboardActivityFeed.vue';
import DashboardImportHistory from './dashboard/DashboardImportHistory.vue';

import ImportLeadsDialog from '@/Leads/Components/ImportLeadsDialog.vue';
import LeadDiagnosisDialog from '@/Leads/Components/LeadDiagnosisDialog.vue';

interface Activity {
    id: number;
    lead_id: number;
    lead_company_name?: string;
    lead_is_customer?: boolean;
    user_id: number | null;
    user_name: string;
    type: string;
    activity_type: string;
    old_value: string | null;
    new_value: string | null;
    content: string | null;
    metadata: Record<string, unknown> | null;
    created_at: string;
}

interface ImportHistoryItem {
    id: number;
    title: string;
    status: string;
    total_items: number;
    processed_items: number;
    started_at: string;
    completed_at: string | null;
    duration_seconds: number | null;
    summary: Record<string, unknown> | null;
}

interface ImportStats {
    today: number;
    this_week: number;
    this_month: number;
    total: number;
}

interface ContactPartner {
    id: number;
    name: string;
    email: string;
    total_leads: number;
    converted: number;
    conversion_rate: number;
    status_counts?: {
        neu?: number;
        in_bearbeitung?: number;
        interesse?: number;
        konvertiert?: number;
        kein_interesse?: number;
    };
    leads?: Array<{
        id: number;
        company_name: string;
        status: string;
        priority: string;
        imported_at?: string;
    }>;
}

interface DashboardData {
    activities?: Activity[];
    import_history?: ImportHistoryItem[];
    import_stats?: ImportStats;
    top_ansprechpartner?: ContactPartner[];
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
    stats?: LeadStats;
    dashboard_data?: DashboardData;
    permissions?: {
        can_manage_leads: boolean;
        can_view_all_leads: boolean;
    };
}

const props = withDefaults(defineProps<Props>(), {
    stats: () => ({
        total: 0,
        new: 0,
        in_bearbeitung: 0,
        interesse: 0,
        konvertiert: 0,
        kein_interesse: 0,
        very_high_priority: 0,
        high_priority: 0,
        medium_priority: 0,
        low_priority: 0,
        blocked: 0,
        existing_customers: 0,
    }),
    dashboard_data: () => ({
        import_stats: { today: 0, this_week: 0, this_month: 0, total: 0 },
        import_history: [],
        activities: [],
        top_ansprechpartner: [],
    }),
    permissions: () => ({
        can_manage_leads: true,
        can_view_all_leads: true,
    }),
});

const page = usePage<PageProps & {
    dashboard_data?: Props['dashboard_data'];
}>();

const { t } = useI18n();

const isImporting = ref(false);
const showImportDialog = ref(false);
const isMatchingCustomers = ref(false);
const isDiagnosing = ref(false);
const isLoadingContactPartners = ref(false);
const contactPartners = computed(() => props.dashboard_data?.top_ansprechpartner || page.props.dashboard_data?.top_ansprechpartner || []);
const isRefreshing = ref(false);

const stats = computed<LeadStats>(() => props.stats || {
    total: 0,
    new: 0,
    in_bearbeitung: 0,
    interesse: 0,
    konvertiert: 0,
    kein_interesse: 0,
    very_high_priority: 0,
    high_priority: 0,
    medium_priority: 0,
    low_priority: 0,
    blocked: 0,
    existing_customers: 0,
});

const activities = computed(() => props.dashboard_data?.activities || page.props.dashboard_data?.activities || []);
const importHistory = computed(() => props.dashboard_data?.import_history || page.props.dashboard_data?.import_history || []);
const importStats = computed<ImportStats>(() => props.dashboard_data?.import_stats || page.props.dashboard_data?.import_stats || {
    today: 0,
    this_week: 0,
    this_month: 0,
    total: 0,
});

const hasRunningImport = computed(() => {
    return props.dashboard_data?.import_history?.some(item => item.status === 'running' || item.status === 'queued') ?? false;
});

// Poll for updates if imports are running
let pollInterval: ReturnType<typeof setInterval> | null = null;

const startPolling = () => {
    if (pollInterval) return;
    
    pollInterval = setInterval(() => {
        // Only poll if there are running or queued imports
        const runningImports = props.dashboard_data?.import_history?.some(item => item.status === 'running' || item.status === 'queued');
        
        if (runningImports) {
            router.reload({ 
                only: ['dashboard_data'],
                // @ts-ignore
                preserveScroll: true,
                preserveState: true 
            });
        } else {
            stopPolling();
        }
    }, 5000);
};

const stopPolling = () => {
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
};

onMounted(() => {
    // Check if we need to start polling immediately
    if (props.dashboard_data?.import_history?.some(item => item.status === 'running' || item.status === 'queued')) {
        startPolling();
    }
});

onUnmounted(() => {
    stopPolling();
});

// Watch for manual import completion event from dialog
const handleImportComplete = () => {
    router.reload({ only: ['dashboard_data'] });
    startPolling();
};

const importSalesViewer = async () => {
    isImporting.value = true;
    try {
        await router.post('/leads/import/salesviewer', {}, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                router.reload({ only: ['leads', 'stats'] });
            },
            onFinish: () => {
                isImporting.value = false;
            },
        });
    } catch (error) {
        console.error('Import failed:', error);
        isImporting.value = false;
    }
};

const matchLeadsToCustomers = async () => {
    if (!confirm(t('leads.actions.confirm_compare', 'Möchten Sie alle Leads mit bestehenden Kunden vergleichen? Dies kann einige Zeit dauern.'))) {
        return;
    }

    isMatchingCustomers.value = true;
    try {
        await router.post('/leads/match-customers', {}, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                router.reload({ only: ['leads', 'stats', 'dashboard_data'] });
            },
            onFinish: () => {
                isMatchingCustomers.value = false;
            },
        });
    } catch (error) {
        console.error('Matching failed:', error);
        isMatchingCustomers.value = false;
    }
};

const showDiagnosisDialog = ref(false);

const handleDiagnosisComplete = () => {
    // Reload logic if needed, e.g. reload stats
    router.reload({ only: ['stats', 'dashboard_data'] });
};

const diagnoseLeads = () => {
    showDiagnosisDialog.value = true;
};

// Handle tab changes
const handleTabChange = (value: string | number) => {
    // Data is pre-loaded via computed property now
};
</script>

<template>
    <div class="space-y-8 w-full min-w-0">
        <!-- Header Actions -->
        <div v-if="permissions.can_manage_leads" class="flex items-center justify-end gap-3 mb-4">
            <Button variant="outline" size="sm" :disabled="isMatchingCustomers" @click="matchLeadsToCustomers"
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-white dark:hover:bg-zinc-800 transition-all rounded-xl font-bold h-10 px-4 shadow-sm backdrop-blur-md hover:scale-105 active:scale-95 disabled:opacity-50">
                <Users :class="['mr-2 h-4 w-4', { 'animate-spin': isMatchingCustomers }]" />
                {{ isMatchingCustomers ? $t('leads.actions.compare_loading') : $t('leads.actions.compare_customers') }}
            </Button>
            <Button variant="outline" size="sm" :disabled="isDiagnosing" @click="diagnoseLeads"
                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-white dark:hover:bg-zinc-800 transition-all rounded-xl font-bold h-10 px-4 shadow-sm backdrop-blur-md hover:scale-105 active:scale-95 disabled:opacity-50">
                <Search :class="['mr-2 h-4 w-4', { 'animate-spin': isDiagnosing }]" />
                {{ isDiagnosing ? $t('leads.actions.check_loading') : $t('leads.actions.check_leads') }}
            </Button>
            <TooltipProvider>
                <Tooltip>
                    <TooltipTrigger as-child>
                        <span tabindex="0">
                            <Button variant="outline" size="sm" :disabled="hasRunningImport" @click="showImportDialog = true"
                                class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-white dark:hover:bg-zinc-800 transition-all rounded-xl font-bold h-10 px-4 shadow-sm backdrop-blur-md hover:scale-105 active:scale-95 disabled:opacity-50">
                                <Upload class="mr-2 h-4 w-4" :class="{ 'animate-pulse text-primary': hasRunningImport }" />
                                {{ hasRunningImport ? $t('leads.actions.import_running') : $t('leads.actions.import') }}
                            </Button>
                        </span>
                    </TooltipTrigger>
                    <TooltipContent v-if="hasRunningImport">
                        <p>{{ $t('leads.actions.import_tooltip') }}</p>
                    </TooltipContent>
                </Tooltip>
            </TooltipProvider>
        </div>

        <!-- Main Content Tabs -->
        <Tabs default-value="overview" class="w-full" @update:model-value="handleTabChange">
            <TabsList
                class="inline-flex h-14 items-center justify-start rounded-2xl bg-white/50 dark:bg-zinc-900/50 p-1.5 text-muted-foreground border border-zinc-200 dark:border-white/10 w-full shadow-sm backdrop-blur-xl">
                <TabsTrigger value="overview"
                    class="flex-1 flex items-center justify-center gap-2 rounded-xl px-6 text-xs font-bold uppercase tracking-wider transition-all data-[state=active]:bg-zinc-100 dark:data-[state=active]:bg-white/10 data-[state=active]:text-foreground data-[state=active]:shadow-sm hover:text-foreground hover:bg-zinc-50 dark:hover:bg-white/5 h-11 ring-offset-transparent focus-visible:ring-0">
                    <TrendingUp class="h-4 w-4" />
                    {{ $t('leads.dashboard.overview') }}
                </TabsTrigger>
                <TabsTrigger value="charts"
                    class="flex-1 flex items-center justify-center gap-2 rounded-xl px-6 text-xs font-bold uppercase tracking-wider transition-all data-[state=active]:bg-zinc-100 dark:data-[state=active]:bg-white/10 data-[state=active]:text-foreground data-[state=active]:shadow-sm hover:text-foreground hover:bg-zinc-50 dark:hover:bg-white/5 h-11 ring-offset-transparent focus-visible:ring-0">
                    <BarChart3 class="h-4 w-4" />
                    {{ $t('leads.dashboard.analysis') }}
                </TabsTrigger>
                <TabsTrigger value="contacts"
                    class="flex-1 flex items-center justify-center gap-2 rounded-xl px-6 text-xs font-bold uppercase tracking-wider transition-all data-[state=active]:bg-zinc-100 dark:data-[state=active]:bg-white/10 data-[state=active]:text-foreground data-[state=active]:shadow-sm hover:text-foreground hover:bg-zinc-50 dark:hover:bg-white/5 h-11 ring-offset-transparent focus-visible:ring-0">
                    <Users class="h-4 w-4" />
                    {{ $t('leads.dashboard.contact_partners') }}
                </TabsTrigger>
                <TabsTrigger value="activities"
                    class="flex-1 flex items-center justify-center gap-2 rounded-xl px-6 text-xs font-bold uppercase tracking-wider transition-all data-[state=active]:bg-zinc-100 dark:data-[state=active]:bg-white/10 data-[state=active]:text-foreground data-[state=active]:shadow-sm hover:text-foreground hover:bg-zinc-50 dark:hover:bg-white/5 h-11 ring-offset-transparent focus-visible:ring-0">
                    <ActivityIcon class="h-4 w-4" />
                    {{ $t('leads.dashboard.activities') }}
                </TabsTrigger>
            </TabsList>

            <!-- Overview Tab -->
            <TabsContent value="overview"
                class="space-y-8 mt-8 min-w-0 animate-in fade-in slide-in-from-bottom-4 duration-500 ring-offset-transparent focus-visible:ring-0">
                <!-- Stats Cards -->
                <DashboardStats :stats="stats" />

                <!-- Import Stats Cards -->
                <DashboardImportStats v-if="permissions.can_manage_leads" :import-stats="importStats" />
            </TabsContent>

            <!-- Charts Tab -->
            <TabsContent value="charts" class="mt-8 min-w-0 animate-in fade-in slide-in-from-bottom-4 duration-500 ring-offset-transparent focus-visible:ring-0">
                <DashboardCharts />
            </TabsContent>

            <!-- Contact Partners Tab -->
            <TabsContent value="contacts" class="mt-8 min-w-0 animate-in fade-in slide-in-from-bottom-4 duration-500 ring-offset-transparent focus-visible:ring-0">
                <DashboardContactPartners :contact-partners="contactPartners" :is-loading="isLoadingContactPartners" />
            </TabsContent>

            <!-- Activities Tab -->
            <TabsContent value="activities"
                class="space-y-8 mt-8 min-w-0 animate-in fade-in slide-in-from-bottom-4 duration-500 ring-offset-transparent focus-visible:ring-0">
                <div>
                    <h2 class="text-xl font-bold text-foreground tracking-tight">{{ $t('leads.dashboard.import_history') }}</h2>
                    <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider mt-1">{{ $t('leads.dashboard.import_history_subtitle') }}</p>
                </div>

                <!-- Activity Timeline & Import History -->
                <div class="grid gap-8 md:grid-cols-2">
                    <DashboardActivityFeed :activities="activities" />
                    <DashboardImportHistory v-if="permissions.can_manage_leads" :import-history="importHistory" />
                </div>
            </TabsContent>
        </Tabs>

        <ImportLeadsDialog v-model:open="showImportDialog" @import-complete="handleImportComplete" />
        <LeadDiagnosisDialog v-model:open="showDiagnosisDialog" @diagnosis-complete="handleDiagnosisComplete" />
    </div>
</template>
