<script setup lang="ts">
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Deferred, router } from '@inertiajs/vue3';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { Building2, Clock, TrendingUp, History, ArrowLeft } from 'lucide-vue-next';
import { Skeleton } from '@/shared/components/ui/skeleton';
import { Button } from '@/shared/components/ui/button';
import { useI18n } from 'vue-i18n';

// Types
import type { LeadData, LeadMetrics, LeadActivity, LeadSession, LeadVisit } from '@/Leads/types';

// Components
import LeadHeader from '@/Leads/Components/LeadHeader.vue';
import LeadMetricsCards from '@/Leads/Components/LeadMetricsCards.vue';
import LeadCompanyInfo from '@/Leads/Components/LeadCompanyInfo.vue';
import LeadInteraction from '@/Leads/Components/LeadInteraction.vue';
import LeadNotes from '@/Leads/Components/LeadNotes.vue';
import LeadReminders from '@/Leads/Components/LeadReminders.vue';
import LeadFiles from '@/Leads/Components/LeadFiles.vue';
import LeadActivityTimeline from '@/Leads/Components/LeadActivityTimeline.vue';
import LeadSessionsTable from '@/Leads/Components/LeadSessionsTable.vue';
import LeadVisitsTable from '@/Leads/Components/LeadVisitsTable.vue';
import LeadStatusDropdown from '@/Leads/Components/LeadStatusDropdown.vue';
import LeadPriorityDropdown from '@/Leads/Components/LeadPriorityDropdown.vue';
import LeadAssignment from '@/Leads/Components/LeadAssignment.vue';
import type { LeadUser } from '@/Leads/types';

const props = defineProps<{
    lead: LeadData;
    metrics?: LeadMetrics;
    activities?: LeadActivity[];
    sessions?: LeadSession[];
    visits?: LeadVisit[];
    users?: LeadUser[];
}>();

const { t } = useI18n();

const breadcrumbs = computed(() => [
    { title: t('leads.breadcrumbs.dashboard', 'Dashboard'), href: '/dashboard' },
    { title: t('leads.breadcrumbs.leads', 'Leads'), href: '/leads' },
    { title: props.lead.company_name || t('leads.breadcrumbs.details', 'Lead Details'), href: `/leads/${props.lead.id}` },
]);
</script>

<template>

    <Head :title="lead.company_name || t('leads.show.fallback_title', 'Lead')" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
            <!-- Header -->
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-4">
                    <div
                        class="h-16 w-16 rounded-full bg-zinc-100 dark:bg-white/5 flex items-center justify-center text-xl font-semibold text-zinc-700 dark:text-zinc-200">
                        {{ lead.company_name ? lead.company_name.substring(0, 2).toUpperCase() : 'LE' }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-foreground">
                            {{ lead.company_name || t('leads.show.unknown_lead', 'Unbekannter Lead') }}
                        </h1>
                        <p v-if="lead.contact_email" class="text-sm text-muted-foreground">
                            {{ lead.contact_email }}
                        </p>
                    </div>
                </div>
                <!-- Actions -->
                <div class="flex gap-2">
                     <Button variant="outline" @click="router.visit('/leads')">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        {{ t('leads.back') }}
                    </Button>
                </div>
            </div>

            <!-- Metrics (Deferred) -->
            <Deferred data="metrics">
                <template #fallback>
                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="h-32 rounded-xl bg-zinc-100 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 animate-pulse"
                            v-for="i in 3" :key="i"></div>
                    </div>
                </template>
                <template #default>
                    <LeadMetricsCards v-if="metrics" :metrics="metrics" />
                </template>
            </Deferred>

            <!-- Tabs -->
            <Tabs default-value="overview" class="w-full">
                <TabsList
                    class="bg-zinc-100 dark:bg-zinc-800/50 border border-zinc-200 dark:border-white/10 mb-6 w-auto inline-flex h-10 items-center justify-center rounded-md p-1 text-muted-foreground">
                    <TabsTrigger value="overview"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm">
                        <Building2 class="mr-2 h-3.5 w-3.5" />
                        {{ t('leads.tabs.overview', 'Übersicht') }}
                    </TabsTrigger>
                    <TabsTrigger value="sessions"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm">
                        <Clock class="mr-2 h-3.5 w-3.5" />
                        {{ t('leads.tabs.sessions', 'Sessions') }}
                    </TabsTrigger>
                    <TabsTrigger value="visits"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm">
                        <TrendingUp class="mr-2 h-3.5 w-3.5" />
                        {{ t('leads.tabs.visits', 'Navigationsverlauf') }}
                    </TabsTrigger>
                    <TabsTrigger value="activities"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-background data-[state=active]:text-foreground data-[state=active]:shadow-sm">
                        <History class="mr-2 h-3.5 w-3.5" />
                        {{ t('leads.tabs.activities', 'Aktivitäten') }}
                    </TabsTrigger>
                </TabsList>

                <TabsContent value="overview" class="space-y-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                        <!-- Left Sidebar: Status, Priority, Companies -->
                        <div class="space-y-6 lg:col-span-1">
                            <LeadCompanyInfo :lead="lead" />

                            <!-- Status & Priority -->
                            <div
                                class="space-y-4 rounded-xl border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 p-6 backdrop-blur-xl shadow-sm">
                                <div class="space-y-2">
                                    <p class="text-sm font-medium text-muted-foreground uppercase tracking-wider">{{ t('leads.status.label') }}
                                    </p>
                                    <LeadStatusDropdown :model-value="lead.status" :lead-id="lead.id"
                                        @update:model-value="lead.status = $event" />
                                </div>
                                <div class="space-y-2" v-if="lead.priority">
                                    <p class="text-sm font-medium text-muted-foreground uppercase tracking-wider">
                                        {{ t('leads.priority.label') }}</p>
                                    <LeadPriorityDropdown :model-value="lead.priority" :lead-id="lead.id"
                                        @update:model-value="lead.priority = $event" />
                                </div>
                                <div class="space-y-2">
                                    <p class="text-sm font-medium text-muted-foreground uppercase tracking-wider">
                                        {{ t('leads.assignment.label') }}</p>
                                    <LeadAssignment 
                                        :lead-id="lead.id" 
                                        :assigned-users="lead.assigned_users || []" 
                                        :available-users="users || []" 
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="space-y-6 lg:col-span-2">
                            <LeadInteraction :lead-id="lead.id" :interaction="lead.interaction" />
                            <LeadReminders :lead-id="lead.id" :reminders="lead.reminders || []" />
                            <LeadNotes :lead-id="lead.id" :notes="lead.notes || []" />
                            <LeadFiles :lead-id="lead.id" :files="lead.files || []" />
                        </div>
                    </div>
                </TabsContent>

                <TabsContent value="sessions" class="space-y-6">
                    <Deferred data="sessions">
                        <template #fallback>
                            <div
                                class="h-64 w-full rounded-xl bg-zinc-100 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 animate-pulse">
                            </div>
                        </template>
                        <template #default>
                            <div class="grid gap-6">
                                <LeadSessionsTable v-if="sessions" :sessions="sessions" />
                            </div>
                        </template>
                    </Deferred>
                </TabsContent>

                <TabsContent value="visits" class="space-y-6">
                    <Deferred data="visits">
                        <template #fallback>
                            <div
                                class="h-64 w-full rounded-xl bg-zinc-100 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 animate-pulse">
                            </div>
                        </template>
                        <template #default>
                            <div class="grid gap-6">
                                <LeadVisitsTable v-if="visits" :visits="visits" />
                            </div>
                        </template>
                    </Deferred>
                </TabsContent>

                <TabsContent value="activities" class="space-y-6">
                    <Deferred data="activities">
                        <template #fallback>
                            <div
                                class="h-64 w-full rounded-xl bg-zinc-100 dark:bg-zinc-900/50 border border-zinc-200 dark:border-white/5 animate-pulse">
                            </div>
                        </template>
                        <template #default>
                            <div class="grid gap-6">
                                <LeadActivityTimeline v-if="activities" :activities="activities" />
                            </div>
                        </template>
                    </Deferred>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
