<script setup lang="ts">
import { computed, ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useI18n } from 'vue-i18n';
import { route } from 'ziggy-js';
import type { Lead } from '@/Leads/Types/Lead';
import { formatDate, formatDateTime } from '@/shared/lib/formatters';
import { TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
    DropdownMenuCheckboxItem,
} from '@/shared/components/ui/dropdown-menu';
import Empty from '@/shared/components/ui/empty/Empty.vue';
import {
    MoreVertical,
    Globe,
    Clock,
    TrendingUp,
    AlertCircle,
    CheckCircle2,
    XCircle,
    Ban,
    Eye,
    Mail,
    Phone,
    MapPin,
    Building2,
    User,
    Calendar,
    Settings2,
    Filter,
    ChevronDown,
    ChevronRight,
    AlertTriangle,
    Activity,
} from 'lucide-vue-next';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/shared/components/ui/alert-dialog';

const { t } = useI18n();

interface Props {
    leads: Lead[];
    pagination?: {
        total: number;
        current_page: number;
        per_page: number;
        last_page: number;
        has_more_pages: boolean;
    };
    users?: { id: number; name: string }[];
    permissions?: {
        can_manage_leads: boolean;
        can_view_all_leads: boolean;
    };
    sortBy?: string;
    direction?: 'asc' | 'desc';
}

const props = withDefaults(defineProps<Props>(), {
    sortBy: 'imported_at',
    direction: 'desc'
});

const emit = defineEmits<{
    (e: 'sort-change', payload: { sort: string; direction: 'asc' | 'desc' }): void;
}>();

// Selection State
const selectedLeads = ref<Set<number>>(new Set());
const allLeadsSelected = computed(() => {
    return props.leads.length > 0 && props.leads.every(lead => selectedLeads.value.has(lead.id));
});

const toggleSelectAll = () => {
    if (allLeadsSelected.value) {
        selectedLeads.value.clear();
    } else {
        props.leads.forEach(lead => selectedLeads.value.add(lead.id));
    }
};

const toggleSelection = (leadId: number) => {
    if (selectedLeads.value.has(leadId)) {
        selectedLeads.value.delete(leadId);
    } else {
        selectedLeads.value.add(leadId);
    }
};

// Bulk Assignment State
const isBulkAssignOpen = ref(false);
const bulkAssignUser = ref<string>('');
const bulkAssignLoading = ref(false);

const handleBulkAssign = () => {
    if (!bulkAssignUser.value || selectedLeads.value.size === 0) return;

    bulkAssignLoading.value = true;
    router.post(route('leads.bulk-assign'), {
        lead_ids: Array.from(selectedLeads.value),
        user_id: bulkAssignUser.value,
    }, {
        onSuccess: () => {
            selectedLeads.value.clear();
            isBulkAssignOpen.value = false;
            bulkAssignUser.value = '';
            toast.success(t('leads.messages.assigned', 'Leads erfolgreich zugewiesen'));
        },
        onError: () => {
             toast.error(t('leads.messages.assign_error', 'Fehler bei der Zuweisung'));
        },
        onFinish: () => {
            bulkAssignLoading.value = false;
        }
    });
};

// Expanded rows state
const expandedRows = ref<Set<number>>(new Set());

const toggleRow = (leadId: number) => {
    if (expandedRows.value.has(leadId)) {
        expandedRows.value.delete(leadId);
    } else {
        expandedRows.value.add(leadId);
    }
};

const isBlockDialogOpen = ref(false);
const leadToBlock = ref<number | null>(null);



const handleSort = (field: string) => {
    let newDirection: 'asc' | 'desc' = 'desc';
    if (props.sortBy === field) {
        newDirection = props.direction === 'asc' ? 'desc' : 'asc';
    }
    emit('sort-change', { sort: field, direction: newDirection });
};

// Status configuration with colors
// Status configuration with colors
const statusConfig = (status: Lead['status']) => {
    const configs: Record<string, any> = {
        new: {
            label: t('leads.status.new', 'Neu'),
            variant: 'secondary' as const,
            icon: Clock,
            color: 'bg-muted text-blue-500 dark:text-blue-400 border-border',
        },
        in_progress: {
            label: t('leads.status.in_progress', 'In Bearbeitung'),
            variant: 'default' as const,
            icon: TrendingUp,
            color: 'bg-muted text-purple-500 dark:text-purple-400 border-border',
        },
        interested: {
            label: t('leads.status.interested', 'Interesse'),
            variant: 'default' as const,
            icon: AlertCircle,
            color: 'bg-muted text-yellow-500 dark:text-yellow-400 border-border',
        },
        converted: {
            label: t('leads.status.converted', 'Konvertiert'),
            variant: 'default' as const,
            icon: CheckCircle2,
            color: 'bg-muted text-green-500 dark:text-green-400 border-border',
        },
        no_interest: {
            label: t('leads.status.no_interest', 'Kein Interesse'),
            variant: 'destructive' as const,
            icon: XCircle,
            color: 'bg-muted text-muted-foreground border-border',
        },
    };
    return configs[status] || configs.new;
};

// Priority configuration with colors
const priorityConfig = (priority: Lead['priority']) => {
    const configs: Record<string, any> = {
        low: {
            label: t('leads.priority.low', 'Niedrig'),
            variant: 'secondary' as const,
            color: 'bg-muted text-muted-foreground border-border',
            dotColor: 'bg-zinc-500',
        },
        medium: {
            label: t('leads.priority.medium', 'Mittel'),
            variant: 'default' as const,
            color: 'bg-muted text-orange-500 dark:text-orange-400 border-border',
            dotColor: 'bg-orange-500',
        },
        high: {
            label: t('leads.priority.high', 'Hoch'),
            variant: 'destructive' as const,
            color: 'bg-muted text-red-500 dark:text-red-400 border-border',
            dotColor: 'bg-red-500',
        },
        very_high: {
            label: t('leads.priority.very_high', 'Sehr hoch'),
            variant: 'destructive' as const,
            color: 'bg-red-100 dark:bg-red-950/30 text-red-600 dark:text-red-500 border-red-200 dark:border-red-500/20',
            dotColor: 'bg-red-600 dark:bg-red-500 animate-pulse',
        },
    };
    return configs[priority] || configs.medium;
};

// Check if reminder is upcoming (within 24 hours)
const isUpcomingReminder = (remindAt: string | null | undefined): boolean => {
    if (!remindAt) return false;
    const reminderDate = new Date(remindAt);
    const now = new Date();
    const diff = reminderDate.getTime() - now.getTime();
    return diff > 0 && diff <= 24 * 60 * 60 * 1000; // Within 24 hours
};

// Check if reminder is overdue
const isOverdueReminder = (remindAt: string | null | undefined): boolean => {
    if (!remindAt) return false;
    return new Date(remindAt) < new Date();
};

const handleStatusChange = (leadId: number, status: Lead['status']) => {
    router.patch(`/leads/${leadId}/status`, { status }, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success(t('leads.messages.status_updated', 'Status erfolgreich aktualisiert'));
        }
    });
};

const handlePriorityChange = (leadId: number, priority: Lead['priority']) => {
    router.patch(`/leads/${leadId}/priority`, { priority }, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success(t('leads.messages.priority_updated', 'Priorität erfolgreich aktualisiert'));
        }
    });
};

const handleBlock = (leadId: number) => {
    leadToBlock.value = leadId;
    isBlockDialogOpen.value = true;
};

const confirmBlock = () => {
    if (leadToBlock.value) {
        router.patch(`/leads/${leadToBlock.value}/block`, {}, {
            preserveScroll: true,
            onSuccess: () => {
                toast.success(t('leads.messages.blocked', 'Lead blockiert'));
                isBlockDialogOpen.value = false;
                leadToBlock.value = null;
            }
        });
    }
};

const handleUnblock = (leadId: number) => {
    router.patch(`/leads/${leadId}/unblock`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success(t('leads.messages.unblocked', 'Lead entsperrt'));
        }
    });
};



// Activity formatting helpers
const formatActivityType = (type: string): string => {
    const types: Record<string, string> = {
        'status_changed': t('leads.activity.status_change', 'Status geändert'),
        'priority_changed': t('leads.activity.priority_change', 'Priorität geändert'),
        'assigned': t('leads.activity.assigned', 'Zugewiesen'),
        'blocked': t('leads.activity.blocked', 'Blockiert'),
        'unblocked': t('leads.activity.unblocked', 'Entsperrt'),
        'imported': t('leads.activity.imported', 'Importiert'),
    };
    return types[type] || type;
};

const formatActivityContent = (activity: any): string => {
    if (activity.content) {
        return activity.content;
    }

    if (activity.activity_type === 'status_changed' && activity.old_value && activity.new_value) {
        return t('leads.activity.status_change', { old: formatStatus(activity.old_value), new: formatStatus(activity.new_value) }, `von "${formatStatus(activity.old_value)}" zu "${formatStatus(activity.new_value)}"`);
    }

    if (activity.activity_type === 'priority_changed' && activity.old_value && activity.new_value) {
        return t('leads.activity.priority_change', { old: formatPriority(activity.old_value), new: formatPriority(activity.new_value) }, `von "${formatPriority(activity.old_value)}" zu "${formatPriority(activity.new_value)}"`);
    }

    return '';
};

const formatStatus = (status: string): string => {
    const statuses: Record<string, string> = {
        'new': t('leads.status.new', 'Neu'),
        'in_progress': t('leads.status.in_progress', 'In Bearbeitung'),
        'interested': t('leads.status.interested', 'Interesse'),
        'converted': t('leads.status.converted', 'Konvertiert'),
        'no_interest': t('leads.status.no_interest', 'Kein Interesse'),
    };
    return statuses[status] || status;
};

const formatPriority = (priority: string): string => {
    const priorities: Record<string, string> = {
        'low': t('leads.priority.low', 'Niedrig'),
        'medium': t('leads.priority.medium', 'Mittel'),
        'high': t('leads.priority.high', 'Hoch'),
        'very_high': t('leads.priority.very_high', 'Sehr hoch'),
    };
    return priorities[priority] || priority;
};

const formatRelativeTime = (dateString: string | null | undefined): string => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now.getTime() - date.getTime();
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);

    if (diffMins < 1) return t('leads.time.just_now', 'gerade eben');
    if (diffMins < 60) return t('leads.time.minutes_ago', { min: diffMins }, `vor ${diffMins} Min.`);
    if (diffHours < 24) return t('leads.time.hours_ago', { hours: diffHours }, `vor ${diffHours} Std.`);
    if (diffDays < 7) return t('leads.time.days_ago', { days: diffDays }, `vor ${diffDays} Tag${diffDays > 1 ? 'en' : ''}`);
    return formatDateTime(dateString);
};
</script>

<template>
    <div class="space-y-4 w-full min-w-0 overflow-hidden relative">
        
        <!-- Bulk Action Bar -->
        <div v-if="selectedLeads.size > 0" class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg animate-in slide-in-from-top-2">
            <div class="flex items-center gap-4">
                <span class="font-medium text-blue-700 dark:text-blue-300">{{ t('leads.table.selected', { count: selectedLeads.size }, `${selectedLeads.size} Leads ausgewählt`) }}</span>
                <Button variant="outline" size="sm" @click="selectedLeads.clear()">{{ t('leads.table.clear_selection', 'Auswahl aufheben') }}</Button>
            </div>
            <div class="flex items-center gap-2">
                 <select v-model="bulkAssignUser" class="h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm ring-offset-background focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50">
                    <option value="" disabled selected>{{ t('leads.list.select_user', 'Benutzer wählen...') }}</option>
                    <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
                </select>
                <Button :disabled="!bulkAssignUser || bulkAssignLoading" @click="handleBulkAssign">
                    <span v-if="bulkAssignLoading" class="animate-spin mr-2 h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
                    {{ t('leads.list.assign_button', 'Zuweisen') }}
                </Button>
            </div>
        </div>

        <div v-if="leads.length === 0" class="py-12">
            <Empty :title="t('leads.list.empty_title', 'Keine Leads gefunden')"
                :description="t('leads.list.empty_description', 'Es wurden keine Leads gefunden, die den Filterkriterien entsprechen.')" />
        </div>

        <Card v-else
            class="grid grid-cols-[minmax(0,1fr)] overflow-hidden shadow-sm border border-zinc-200 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl w-full">
            <ScrollArea class="w-full">
                <table
                    class="caption-bottom text-sm relative min-w-full border-collapse text-left">
                    <TableHeader class="bg-muted/50 dark:bg-white/5">
                        <TableRow class="border-zinc-200 dark:border-white/5 hover:bg-transparent">
                            <TableHead class="w-[40px] py-4">
                                <div class="flex items-center justify-center">
                                    <input type="checkbox" 
                                        :checked="allLeadsSelected" 
                                        @change="toggleSelectAll"
                                        class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary"
                                    />
                                </div>
                            </TableHead>
                            <TableHead class="w-[48px] py-4"></TableHead>
                            <TableHead class="min-w-[180px]">
                                <div class="flex items-center gap-2">
                                    <Building2 class="h-3.5 w-3.5 text-muted-foreground" />
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground">{{ t('leads.table.company', 'Firma') }}</span>
                                </div>
                            </TableHead>
                            <TableHead class="min-w-[180px]">
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground">{{ t('leads.table.location', 'Standort') }}</span>
                            </TableHead>
                            <TableHead class="w-[120px]">
                                <div class="flex items-center gap-2">
                                    <User class="h-3.5 w-3.5 text-muted-foreground" />
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground">{{ t('leads.table.team', 'Team') }}</span>
                                </div>
                            </TableHead>
                             <TableHead class="w-[80px] text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <CheckCircle2 class="h-3.5 w-3.5 text-muted-foreground" />
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground">{{ t('leads.table.customer', 'Kunde') }}</span>
                                </div>
                            </TableHead>
                            <TableHead class="w-[140px] cursor-pointer hover:text-foreground transition-colors" @click="handleSort('imported_at')">
                                <div class="flex items-center gap-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider">{{ t('leads.table.status', 'Status') }}</span>
                                    <div v-if="sortBy === 'imported_at'" class="flex flex-col">
                                        <ChevronDown v-if="direction === 'desc'" class="h-3 w-3" />
                                        <ChevronDown v-else class="h-3 w-3 rotate-180" />
                                    </div>
                                </div>
                            </TableHead>
                            <TableHead class="w-[120px] cursor-pointer hover:text-foreground transition-colors" @click="handleSort('priority')">
                                <div class="flex items-center gap-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider">{{ t('leads.table.priority', 'Priorität') }}</span>
                                    <div v-if="sortBy === 'priority'" class="flex flex-col">
                                        <ChevronDown v-if="direction === 'desc'" class="h-3 w-3" />
                                        <ChevronDown v-else class="h-3 w-3 rotate-180" />
                                    </div>
                                </div>
                            </TableHead>
                            <TableHead class="w-[48px]">
                                <div class="flex items-center justify-center">
                                    <AlertTriangle class="h-3.5 w-3.5 text-muted-foreground" />
                                </div>
                            </TableHead>
                            <TableHead class="w-[60px]"></TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <template v-for="lead in leads" :key="lead.id">
                            <TableRow :class="[
                                'group transition-all hover:bg-muted/50 dark:hover:bg-white/[0.03] cursor-pointer border-zinc-200 dark:border-white/5',
                                { 'opacity-40': lead.is_blocked },
                                { 'bg-yellow-500/10 dark:bg-yellow-500/5 hover:bg-yellow-500/20 dark:hover:bg-yellow-500/10': lead.has_reminders && lead.upcoming_reminders && lead.upcoming_reminders.length > 0 },
                            ]" @click="toggleRow(lead.id)">
                                <!-- Checkbox -->
                                <TableCell class="w-[40px] py-4" @click.stop>
                                    <div class="flex items-center justify-center">
                                        <input type="checkbox" 
                                            :checked="selectedLeads.has(lead.id)"
                                            @change="toggleSelection(lead.id)"
                                            class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary"
                                        />
                                    </div>
                                </TableCell>

                                <!-- Expand/Collapse -->
                                <TableCell class="w-[48px]">
                                    <Button variant="ghost" size="sm"
                                        class="h-7 w-7 p-0 text-muted-foreground hover:text-foreground"
                                        @click.stop="toggleRow(lead.id)">
                                        <ChevronRight v-if="!expandedRows.has(lead.id)"
                                            class="h-4 w-4 transition-transform" />
                                        <ChevronDown v-else class="h-4 w-4 transition-transform" />
                                    </Button>
                                </TableCell>

                            <!-- Company -->
                                <TableCell class="py-4">
                                    <div class="flex flex-col group/link">
                                        <div class="flex items-center gap-2">
                                            <Link :href="`/leads/${lead.id}`" class="font-bold text-sm text-foreground group-hover/link:text-primary transition-colors truncate" @click.stop>
                                                {{ lead.company_name }}
                                            </Link>
                                            
                                            <a v-if="lead.website" :href="lead.website" target="_blank" rel="noopener noreferrer"
                                                class="text-muted-foreground hover:text-primary transition-colors" @click.stop :title="t('leads.list.website_tooltip', 'Website öffnen')">
                                                <Globe class="h-3.5 w-3.5" />
                                            </a>
                                        </div>
                                        <span v-if="lead.website"
                                            class="text-[10px] text-muted-foreground font-medium truncate mt-0.5">
                                            {{ lead.website.replace(/^https?:\/\//, '') }}
                                        </span>
                                    </div>
                                </TableCell>

                                <!-- Location (Standort: PLZ/City, Country/State, Region) -->
                                <TableCell class="py-4">
                                    <div class="flex flex-col gap-1">
                                        <!-- City & Country -->
                                        <div class="flex items-center gap-1.5">
                                             <Badge v-if="lead.company_country_code" variant="outline" class="text-[10px] px-1 py-0 h-4 min-w-[24px] justify-center bg-background">
                                                {{ lead.company_country_code }}
                                            </Badge>
                                            <span v-if="lead.company_zip || lead.company_city" class="text-xs font-medium text-foreground truncate max-w-[140px]" :title="`${lead.company_zip} ${lead.company_city}`">
                                                {{ lead.company_zip }} {{ lead.company_city }}
                                            </span>
                                            <span v-else class="text-muted-foreground text-xs">-</span>
                                        </div>
                                        
                                        <!-- State & Region -->
                                        <div v-if="lead.company_state || lead.region" class="flex flex-wrap gap-1.5 items-center">
                                            <span v-if="lead.company_state" class="text-[10px] text-muted-foreground truncate max-w-[100px]" :title="lead.company_state">
                                                {{ lead.company_state }}
                                            </span>
                                            <span v-if="lead.company_state && lead.region" class="text-[10px] text-muted-foreground/50">•</span>
                                            <Badge v-if="lead.region" variant="secondary" class="text-[9px] px-1 py-0 h-4 font-normal text-muted-foreground bg-muted/50">
                                                {{ lead.region }}
                                            </Badge>
                                        </div>
                                    </div>
                                </TableCell>

                                <!-- Team (Assigned) -->
                                <TableCell class="py-4">
                                    <div v-if="lead.assigned_users && lead.assigned_users.length > 0" class="flex -space-x-2 overflow-hidden pl-1 py-1">
                                        <div v-for="(user, index) in lead.assigned_users.slice(0, 3)" :key="user.id"
                                            class="flex items-center justify-center h-7 w-7 rounded-full ring-2 ring-background bg-primary/10 text-primary text-[10px] font-bold uppercase select-none"
                                            :title="user.name">
                                            {{ user.name.charAt(0) }}
                                        </div>
                                        <div v-if="lead.assigned_users.length > 3" 
                                            class="flex items-center justify-center h-7 w-7 rounded-full ring-2 ring-background bg-muted text-muted-foreground text-[9px] font-bold select-none"
                                            :title="`${lead.assigned_users.length - 3} weitere`">
                                            +{{ lead.assigned_users.length - 3 }}
                                        </div>
                                    </div>
                                    <span v-else class="text-muted-foreground text-[10px] italic py-1">{{ t('leads.list.unassigned', 'Unassigned') }}</span>
                                </TableCell>

                                <!-- Is Customer -->
                                <TableCell class="py-4">
                                    <div v-if="lead.company_is_customer" class="flex items-center justify-center">
                                        <div class="h-6 w-6 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center" :title="t('leads.details.is_customer', 'Bestehender Kunde')">
                                            <CheckCircle2 class="h-4 w-4 text-green-600 dark:text-green-500" />
                                        </div>
                                    </div>
                                    <span v-else class="flex justify-center text-muted-foreground/30">-</span>
                                </TableCell>

                                <!-- Status & Imported -->
                                <TableCell class="py-4">
                                    <div class="flex flex-col gap-1.5">
                                        <Badge
                                            :class="['text-[10px] font-bold uppercase px-2 py-0.5 rounded border w-fit whitespace-nowrap', statusConfig(lead.status).color]">
                                            {{ statusConfig(lead.status).label }}
                                        </Badge>
                                        <div v-if="lead.imported_at" class="text-[9px] text-muted-foreground flex items-center gap-1" :title="formatDateTime(lead.imported_at)">
                                            <Calendar class="h-2.5 w-2.5" />
                                            {{ formatDate(lead.imported_at) }}
                                        </div>
                                        <Badge v-if="lead.is_blocked" variant="destructive"
                                            class="text-[9px] font-bold uppercase px-1.5 py-0 bg-red-950/50 border-red-500/20 text-red-500 w-fit">
                                            {{ t('leads.status.blocked', 'Blocked') }}
                                        </Badge>
                                    </div>
                                </TableCell>

                                <!-- Priority -->
                                <TableCell class="py-4">
                                    <Badge
                                        :class="['text-[10px] font-bold uppercase px-2 py-0.5 rounded border', priorityConfig(lead.priority).color]">
                                        <span
                                            :class="['w-1 h-1 rounded-full mr-1.5', priorityConfig(lead.priority).dotColor]" />
                                        {{ priorityConfig(lead.priority).label }}
                                    </Badge>
                                </TableCell>

                                <!-- Reminders -->
                                <TableCell class="py-4">
                                    <div v-if="lead.reminders && lead.reminders.length > 0" class="flex justify-center">
                                        <AlertTriangle :class="[
                                            'h-4 w-4',
                                            isOverdueReminder(lead.reminders[0]?.remind_at)
                                                ? 'text-red-500 shadow-[0_0_8px_rgba(239,68,68,0.3)]'
                                                : isUpcomingReminder(lead.reminders[0]?.remind_at)
                                                    ? 'text-yellow-500 shadow-[0_0_8px_rgba(234,179,8,0.3)]'
                                                    : 'text-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.3)]',
                                        ]" />
                                    </div>
                                    <span v-else class="text-zinc-800">-</span>
                                </TableCell>



                                <!-- Actions -->
                                <TableCell class="py-2 relative" @click.stop>
                                    <DropdownMenu>
                                        <DropdownMenuTrigger as-child>
                                            <Button variant="ghost" size="sm" class="h-7 w-7 p-0">
                                                <MoreVertical class="h-3.5 w-3.5" />
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent align="end" class="w-48 z-50">
                                            <DropdownMenuItem as-child>
                                                <Link :href="`/leads/${lead.id}`"
                                                    class="flex items-center gap-2 cursor-pointer">
                                                    <Eye class="h-4 w-4" />
                                                    {{ t('leads.actions.view', 'Anzeigen') }}
                                                </Link>
                                            </DropdownMenuItem>
                                            <DropdownMenuSeparator />
                                            <DropdownMenuLabel>{{ t('leads.status.label', 'Status') }}</DropdownMenuLabel>
                                            <DropdownMenuItem @click="handleStatusChange(lead.id, 'new')">
                                                {{ t('leads.status.new', 'Neu') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handleStatusChange(lead.id, 'in_progress')">
                                                {{ t('leads.status.in_progress', 'In Bearbeitung') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handleStatusChange(lead.id, 'interested')">
                                                {{ t('leads.status.interested', 'Interesse') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handleStatusChange(lead.id, 'converted')">
                                                {{ t('leads.status.converted', 'Konvertiert') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handleStatusChange(lead.id, 'no_interest')">
                                                {{ t('leads.status.no_interest', 'Kein Interesse') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuSeparator />
                                            <DropdownMenuLabel>{{ t('leads.priority.label', 'Priorität') }}</DropdownMenuLabel>
                                            <DropdownMenuItem @click="handlePriorityChange(lead.id, 'very_high')">
                                                {{ t('leads.priority.very_high', 'Sehr hoch') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handlePriorityChange(lead.id, 'high')">
                                                {{ t('leads.priority.high', 'Hoch') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handlePriorityChange(lead.id, 'medium')">
                                                {{ t('leads.priority.medium', 'Mittel') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem @click="handlePriorityChange(lead.id, 'low')">
                                                {{ t('leads.priority.low', 'Niedrig') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuSeparator />
                                            <DropdownMenuItem v-if="!lead.is_blocked" @click="handleBlock(lead.id)"
                                                class="text-destructive">
                                                <Ban class="mr-2 h-4 w-4" />
                                                {{ t('leads.actions.block', 'Blockieren') }}
                                            </DropdownMenuItem>
                                            <DropdownMenuItem v-else @click="handleUnblock(lead.id)">
                                                {{ t('leads.actions.unblock', 'Entsperren') }}
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </TableCell>
                            </TableRow>

                            <!-- Expanded Details Row -->
                            <TableRow v-if="expandedRows.has(lead.id)" class="bg-muted/20">
                                <TableCell :colspan="10"
                                    class="p-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <!-- Contact Details -->
                                        <div class="space-y-2">
                                            <h4 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.contact', 'Kontakt') }}</h4>
                                            <div class="space-y-1.5">
                                                <div v-if="lead.contact_name" class="font-medium text-sm">
                                                    {{ lead.contact_name }}
                                                </div>
                                                <div v-else class="text-sm text-muted-foreground italic">
                                                    {{ t('leads.list.no_name', 'Kein Name') }}
                                                </div>
                                                <div v-if="lead.phone" class="flex items-center gap-2 text-sm">
                                                    <Phone class="h-3.5 w-3.5 text-muted-foreground" />
                                                    <a :href="`tel:${lead.phone}`" class="hover:underline">{{ lead.phone
                                                    }}</a>
                                                </div>
                                                <div v-if="lead.email" class="flex items-center gap-2 text-sm">
                                                    <Mail class="h-3.5 w-3.5 text-muted-foreground" />
                                                    <a :href="`mailto:${lead.email}`" class="hover:underline">{{
                                                        lead.email }}</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Engagement Stats (New) -->
                                        <div class="space-y-2">
                                            <h4 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.engagement', 'Engagement') }}</h4>
                                            <div class="space-y-1.5">
                                                <div class="flex items-center gap-2 text-sm">
                                                    <Eye class="h-3.5 w-3.5 text-muted-foreground" />
                                                    <span class="font-medium">{{ lead.total_visits || 0 }}</span>
                                                    <span class="text-muted-foreground">{{ t('leads.details.page_views', 'Seitenaufrufe') }}</span>
                                                </div>
                                                <div class="flex items-center gap-2 text-sm">
                                                    <Clock class="h-3.5 w-3.5 text-muted-foreground" />
                                                    <span class="font-medium">{{ Math.floor((lead.total_duration_seconds || 0) / 60) }} min</span>
                                                    <span class="text-muted-foreground">{{ t('leads.details.duration', 'Gesamtdauer') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Location Details -->
                                        <div class="space-y-2">
                                            <h4
                                                class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.location', 'Standort') }}</h4>
                                            <div class="space-y-1.5 text-sm">
                                                <div v-if="lead.company_country_code" class="flex items-center gap-2">
                                                    <MapPin class="h-3.5 w-3.5 text-muted-foreground" />
                                                    <Badge variant="outline" class="text-xs">
                                                        {{ lead.company_country_code }}
                                                    </Badge>
                                                </div>
                                                <div v-if="lead.company_state" class="text-muted-foreground">
                                                    {{ lead.company_state }}
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Reminders -->
                                        <div v-if="lead.reminders && lead.reminders.length > 0" class="space-y-2">
                                            <h4
                                                class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.reminders', 'Erinnerungen') }}</h4>
                                            <div class="space-y-1.5">
                                                <div v-for="reminder in lead.reminders" :key="reminder.id"
                                                    class="flex items-start gap-2 text-sm">
                                                    <AlertTriangle :class="[
                                                        'h-3.5 w-3.5 mt-0.5 flex-shrink-0',
                                                        isOverdueReminder(reminder.remind_at)
                                                            ? 'text-red-500'
                                                            : isUpcomingReminder(reminder.remind_at)
                                                                ? 'text-yellow-500'
                                                                : 'text-orange-500',
                                                    ]" />
                                                    <div class="flex-1 min-w-0">
                                                        <div class="font-medium">{{ reminder.title }}</div>
                                                        <div class="text-xs text-muted-foreground">
                                                            {{ formatDateTime(reminder.remind_at) }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Activity -->
                                        <div v-if="lead.session_last_activity_at" class="space-y-2">
                                            <h4
                                                class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.last_activity', 'Letzte Aktivität') }}</h4>
                                            <div class="text-sm">
                                                {{ formatDateTime(lead.session_last_activity_at) }}
                                            </div>
                                        </div>

                                        <!-- Assigned Users (Full List) -->
                                        <div v-if="lead.assigned_users && lead.assigned_users.length > 0"
                                            class="space-y-2">
                                            <h4
                                                class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.assigned_to', 'Zugewiesen an') }}</h4>
                                            <div class="flex flex-wrap gap-1.5">
                                                <Badge v-for="user in lead.assigned_users" :key="user.id"
                                                    variant="secondary" class="text-xs">
                                                    {{ user.name }}{{ user.last_name ? ' ' + user.last_name : '' }}
                                                </Badge>
                                            </div>
                                        </div>

                                        <!-- Matched Customer -->
                                        <div v-if="lead.company_is_customer && lead.matched_customer_id"
                                            class="space-y-2">
                                            <h4
                                                class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.matched_customer', 'Zugeordneter Kunde') }}</h4>
                                            <div class="flex items-center gap-2">
                                                <Badge variant="default"
                                                    class="text-xs px-2 py-0.5 bg-green-100 text-green-800 border-green-200">
                                                    <CheckCircle2 class="mr-1 h-3 w-3" />
                                                    {{ t('leads.details.is_customer', 'Bestehender Kunde') }}
                                                </Badge>
                                                <Link :href="`/customers/${lead.matched_customer_id}`"
                                                    class="text-xs text-primary hover:underline">
                                                    {{ t('leads.details.show_customer', 'Kunde anzeigen') }} →
                                                </Link>
                                            </div>
                                        </div>

                                        <!-- Activities -->
                                        <div v-if="lead.activities && lead.activities.length > 0" class="space-y-2">
                                            <h4
                                                class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">
                                                {{ t('leads.details.activities', 'Aktivitäten') }}</h4>
                                            <div class="space-y-1.5 max-h-[200px] overflow-y-auto">
                                                <div v-for="activity in lead.activities.slice(0, 5)" :key="activity.id"
                                                    class="flex items-start gap-2 text-xs p-2 rounded-md bg-muted/50">
                                                    <div class="flex-1">
                                                        <div class="flex items-center gap-1.5 mb-1">
                                                            <span class="font-medium">{{ formatActivityType(activity.type)
                                                            }}</span>
                                                            <span class="text-muted-foreground text-[10px]">{{
                                                                formatRelativeTime(activity.created_at) }}</span>
                                                        </div>
                                                        <div v-if="formatActivityContent(activity)"
                                                            class="text-muted-foreground leading-snug">
                                                            {{ formatActivityContent(activity) }}
                                                        </div>
                                                    </div>
                                                    <div v-if="activity.user"
                                                        class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center text-[10px] font-bold text-primary"
                                                        :title="activity.user.name">
                                                        {{ activity.user.name.charAt(0) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </template>
                    </TableBody>
                </table>
            </ScrollArea>
        </Card>
    </div>
</template>
