<script setup lang="ts">
import { ref } from 'vue';
import { Card } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/shared/components/ui/collapsible';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/shared/components/ui/table';
import { Link } from '@inertiajs/vue3';
import { RefreshCw, ChevronRight, ChevronDown, Building2, Search } from 'lucide-vue-next';
import { formatDate } from '@/shared/lib/formatters';
import { useI18n } from 'vue-i18n';

interface ContactPartnerLead {
    id: number;
    company_name: string;
    status: string;
    priority: string;
    imported_at?: string;
}

interface ContactPartner {
    id: number;
    name: string;
    email: string;
    avatar_url?: string;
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
    leads?: ContactPartnerLead[];
}

interface Props {
    contactPartners: ContactPartner[];
    isLoading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isLoading: false,
});

const { t } = useI18n();
const expandedUsers = ref<Set<number>>(new Set());

const toggleUserExpanded = (userId: number) => {
    if (expandedUsers.value.has(userId)) {
        expandedUsers.value.delete(userId);
    } else {
        expandedUsers.value.add(userId);
    }
};

const isUserExpanded = (userId: number) => expandedUsers.value.has(userId);

const formatStatus = (status: string): string => {
    return t(`leads.status.${status}`);
};

const formatPriority = (priority: string): string => {
    return t(`leads.priority.${priority}`);
};

const searchQueries = ref<Record<number, string>>({});
const statusFilters = ref<Record<number, string>>({});
const visibleLimit = ref<Record<number, number>>({});
const INITIAL_LIMIT = 10;

const getSearchQuery = (userId: number) => searchQueries.value[userId] || '';
const setSearchQuery = (userId: number, query: string) => {
    searchQueries.value[userId] = query;
    // Reset limit when searching
    visibleLimit.value[userId] = INITIAL_LIMIT;
};

const getStatusFilter = (userId: number) => statusFilters.value[userId] || 'all';
const setStatusFilter = (userId: number, status: string) => {
    statusFilters.value[userId] = status;
    // Reset limit when filtering
    visibleLimit.value[userId] = INITIAL_LIMIT;
};

const getVisibleLimit = (userId: number) => visibleLimit.value[userId] || INITIAL_LIMIT;
const loadMore = (userId: number) => {
    const current = visibleLimit.value[userId] || INITIAL_LIMIT;
    visibleLimit.value[userId] = current + 20;
};

const getFilteredLeads = (person: ContactPartner) => {
    if (!person.leads) return [];
    
    let leads = person.leads;
    const query = getSearchQuery(person.id).toLowerCase();
    const status = getStatusFilter(person.id);

    // Filter by Search
    if (query) {
        leads = leads.filter(lead => 
            lead.company_name.toLowerCase().includes(query)
        );
    }

    // Filter by Status
    if (status !== 'all') {
        leads = leads.filter(lead => lead.status === status);
    }

    return leads;
};

const getVisibleLeads = (person: ContactPartner) => {
    const leads = getFilteredLeads(person);
    const limit = getVisibleLimit(person.id);
    return leads.slice(0, limit);
};

const hasMoreLeads = (person: ContactPartner) => {
    const total = getFilteredLeads(person).length;
    const limit = getVisibleLimit(person.id);
    return total > limit;
};

const statusConfig = (status: string) => {
    switch (status) {
        case 'converted': return 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20';
        case 'in_progress': return 'bg-blue-500/10 text-blue-600 border-blue-500/20';
        case 'interested': return 'bg-orange-500/10 text-orange-600 border-orange-500/20';
        case 'no_interest': return 'bg-muted/50 text-muted-foreground border-border';
        case 'new': return 'bg-purple-500/10 text-purple-600 border-purple-500/20';
        default: return 'bg-muted text-muted-foreground border-transparent';
    }
};

const priorityConfig = (priority: string) => {
    switch (priority) {
        case 'very_high': return 'bg-red-500/10 text-red-600 border-red-500/20';
        case 'high': return 'bg-orange-500/10 text-orange-600 border-orange-500/20';
        case 'medium': return 'bg-yellow-500/10 text-yellow-600 border-yellow-500/20';
        case 'low': return 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20';
        default: return 'bg-muted text-muted-foreground border-transparent';
    }
};
</script>

<template>
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold text-foreground tracking-tight">{{ $t('leads.contact_partners.title') }}</h2>
            <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider mt-1">
                {{ $t('leads.contact_partners.subtitle') }}
            </p>
        </div>

        <div v-if="isLoading" class="flex items-center justify-center py-24">
            <RefreshCw class="h-8 w-8 animate-spin text-muted-foreground" />
        </div>

        <div v-else-if="contactPartners && contactPartners.length > 0" class="grid gap-4">
            <Collapsible v-for="person in contactPartners" :key="person.id" :open="isUserExpanded(person.id)"
                class="group/collapsible">
                <Card class="overflow-hidden border-zinc-200/50 dark:border-white/5 shadow-sm hover:shadow-md transition-all duration-300">
                    <div class="p-4 flex flex-col md:flex-row md:items-center gap-4 cursor-pointer hover:bg-muted/30 transition-colors"
                        @click="toggleUserExpanded(person.id)">
                        
                        <!-- User Info -->
                        <div class="flex items-center gap-4 flex-1 min-w-0">
                            <Avatar class="h-12 w-12 border-2 border-background shadow-sm">
                                <AvatarImage :src="person.avatar_url || ''" :alt="person.name" />
                                <AvatarFallback class="bg-primary/10 text-primary font-bold">
                                    {{ person.name.charAt(0) }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="min-w-0">
                                <div class="font-bold text-base truncate">{{ person.name }}</div>
                                <div class="text-xs text-muted-foreground truncate">{{ person.email }}</div>
                            </div>
                        </div>

                        <!-- KPIs -->
                        <div class="flex items-center gap-6 md:gap-12 justify-between md:justify-end w-full md:w-auto">
                            <div class="text-center">
                                <div class="text-xl font-bold tracking-tight">{{ person.total_leads }}</div>
                                <div class="text-[10px] font-bold uppercase text-muted-foreground">{{ $t('leads.contact_partners.leads') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl font-bold tracking-tight text-emerald-600 dark:text-emerald-400">
                                    {{ person.converted }}
                                </div>
                                <div class="text-[10px] font-bold uppercase text-muted-foreground">{{ $t('leads.contact_partners.won') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl font-bold tracking-tight">{{ person.conversion_rate }}%</div>
                                <div class="text-[10px] font-bold uppercase text-muted-foreground">{{ $t('leads.contact_partners.rate') }}</div>
                            </div>
                            <CollapsibleTrigger as-child>
                                <Button variant="ghost" size="icon" class="h-8 w-8 text-muted-foreground shrink-0 rounded-full hover:bg-muted">
                                    <ChevronDown v-if="isUserExpanded(person.id)" class="h-4 w-4 transition-transform duration-300" />
                                    <ChevronRight v-else class="h-4 w-4 transition-transform duration-300" />
                                </Button>
                            </CollapsibleTrigger>
                        </div>
                    </div>

                    <!-- Expanded Content -->
                    <CollapsibleContent>
                        <div class="border-t border-border/50 bg-muted/5">
                            <div class="p-4 md:p-6 space-y-4">
                                <!-- Filters & Search Header -->
                                <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between pb-4 border-b border-border/50">
                                    <!-- Search -->
                                    <div class="relative w-full md:w-64">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <Search class="h-4 w-4 text-muted-foreground" />
                                        </div>
                                        <input 
                                            type="text" 
                                            :placeholder="$t('leads.contact_partners.search_placeholder')" 
                                            class="flex h-9 w-full rounded-md border border-input bg-background/50 px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 pl-9"
                                            :value="getSearchQuery(person.id)"
                                            @input="e => setSearchQuery(person.id, (e.target as HTMLInputElement).value)"
                                        />
                                    </div>
                                    
                                    <!-- Status Filters -->
                                    <div class="flex flex-wrap gap-2">
                                        <Button 
                                            variant="outline" 
                                            size="sm" 
                                            :class="['h-7 text-xs font-bold gap-1.5', getStatusFilter(person.id) === 'all' ? 'bg-primary/10 text-primary border-primary/20' : 'bg-background hover:bg-muted']"
                                            @click="setStatusFilter(person.id, 'all')"
                                        >
                                            {{ $t('leads.contact_partners.all') }}
                                        </Button>
                                        <Button 
                                            variant="outline" 
                                            size="sm" 
                                            :class="['h-7 text-xs font-bold gap-1.5', getStatusFilter(person.id) === 'new' ? 'bg-purple-500/10 text-purple-600 border-purple-500/20' : 'bg-background hover:bg-muted']"
                                            @click="setStatusFilter(person.id, 'new')"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                            {{ $t('leads.status.new') }} ({{ person.status_counts?.neu || 0 }})
                                        </Button>
                                        <Button 
                                            variant="outline" 
                                            size="sm" 
                                            :class="['h-7 text-xs font-bold gap-1.5', getStatusFilter(person.id) === 'in_progress' ? 'bg-blue-500/10 text-blue-600 border-blue-500/20' : 'bg-background hover:bg-muted']"
                                            @click="setStatusFilter(person.id, 'in_progress')"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            {{ $t('leads.status.in_progress') }} ({{ person.status_counts?.in_bearbeitung || 0 }})
                                        </Button>
                                        <Button 
                                            variant="outline" 
                                            size="sm" 
                                            :class="['h-7 text-xs font-bold gap-1.5', getStatusFilter(person.id) === 'interested' ? 'bg-orange-500/10 text-orange-600 border-orange-500/20' : 'bg-background hover:bg-muted']"
                                            @click="setStatusFilter(person.id, 'interested')"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                            {{ $t('leads.status.interested') }} ({{ person.status_counts?.interesse || 0 }})
                                        </Button>
                                        <Button 
                                            variant="outline" 
                                            size="sm" 
                                            :class="['h-7 text-xs font-bold gap-1.5', getStatusFilter(person.id) === 'converted' ? 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20' : 'bg-background hover:bg-muted']"
                                            @click="setStatusFilter(person.id, 'converted')"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $t('leads.status.converted') }} ({{ person.status_counts?.konvertiert || 0 }})
                                        </Button>
                                    </div>
                                </div>
                                
                                <!-- Leads List -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted-foreground">
                                            {{ $t('leads.contact_partners.assigned_leads') }} ({{ getFilteredLeads(person).length }})
                                        </h4>
                                    </div>
                                    
                                    <div class="bg-background border border-border rounded-xl shadow-sm overflow-hidden">
                                        <ScrollArea class="h-[400px]">
                                            <Table>
                                                <TableHeader class="sticky top-0 bg-muted/50 z-10 backdrop-blur-sm">
                                                    <TableRow class="hover:bg-transparent border-b-border/50">
                                                        <TableHead class="h-9 py-2 text-[10px] uppercase font-bold w-[40%]">{{ $t('leads.contact_partners.table.company') }}</TableHead>
                                                        <TableHead class="h-9 py-2 text-[10px] uppercase font-bold w-[20%]">{{ $t('leads.contact_partners.table.status') }}</TableHead>
                                                        <TableHead class="h-9 py-2 text-[10px] uppercase font-bold w-[20%]">{{ $t('leads.contact_partners.table.priority') }}</TableHead>
                                                        <TableHead class="h-9 py-2 text-[10px] uppercase font-bold w-[20%] text-right">{{ $t('leads.contact_partners.table.date') }}</TableHead>
                                                    </TableRow>
                                                </TableHeader>
                                                <TableBody>
                                                    <template v-if="getVisibleLeads(person).length > 0">
                                                        <TableRow v-for="lead in getVisibleLeads(person)" :key="lead.id" 
                                                            class="group hover:bg-muted/30 cursor-pointer border-b-border/50 last:border-0"
                                                        >
                                                            <TableCell class="py-2.5 font-medium">
                                                                <Link :href="`/leads/${lead.id}`" class="flex items-center gap-2 group-hover:text-primary transition-colors">
                                                                    <Building2 class="h-3.5 w-3.5 text-muted-foreground group-hover:text-primary/70" />
                                                                    <span class="truncate">{{ lead.company_name }}</span>
                                                                </Link>
                                                            </TableCell>
                                                            <TableCell class="py-2.5">
                                                                <Badge variant="outline" class="rounded-md px-1.5 py-0 text-[10px] font-bold uppercase border-0 w-fit" :class="statusConfig(lead.status)">
                                                                    {{ formatStatus(lead.status) }}
                                                                </Badge>
                                                            </TableCell>
                                                            <TableCell class="py-2.5">
                                                                <div class="flex items-center gap-1.5">
                                                                    <div :class="['w-1.5 h-1.5 rounded-full', priorityConfig(lead.priority).split(' ')[1].replace('text-', 'bg-')]"></div>
                                                                    <span class="text-xs font-medium">{{ formatPriority(lead.priority) }}</span>
                                                                </div>
                                                            </TableCell>
                                                            <TableCell class="py-2.5 text-right text-xs text-muted-foreground tabular-nums">
                                                                {{ lead.imported_at ? formatDate(lead.imported_at) : '-' }}
                                                            </TableCell>
                                                        </TableRow>
                                                    </template>
                                                    <TableRow v-else>
                                                        <TableCell colspan="4" class="h-24 text-center">
                                                            <div class="flex flex-col items-center justify-center text-muted-foreground gap-1">
                                                                <Building2 class="h-8 w-8 opacity-20" />
                                                                <span class="text-xs font-medium">{{ $t('leads.contact_partners.empty') }}</span>
                                                            </div>
                                                        </TableCell>
                                                    </TableRow>
                                                </TableBody>
                                            </Table>
                                            
                                            <!-- Load More Trigger -->
                                            <div v-if="hasMoreLeads(person)" class="p-2 border-t border-border/50 text-center bg-muted/20">
                                                <Button variant="ghost" size="sm" class="h-7 text-xs font-medium text-muted-foreground hover:text-foreground w-full" @click="loadMore(person.id)">
                                                    {{ $t('leads.contact_partners.actions.load_more') }} (+20)
                                                </Button>
                                            </div>
                                        </ScrollArea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CollapsibleContent>
                </Card>
            </Collapsible>
        </div>

        <div v-else class="flex flex-col items-center justify-center py-24 text-center space-y-3">
            <div class="h-12 w-12 rounded-full bg-muted/50 flex items-center justify-center">
                <RefreshCw class="h-6 w-6 text-muted-foreground opacity-50" />
            </div>
            <div class="text-muted-foreground font-medium">{{ $t('leads.contact_partners.no_data') }}</div>
        </div>
    </div>
</template>
