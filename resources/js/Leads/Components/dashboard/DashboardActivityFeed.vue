<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Link } from '@inertiajs/vue3';
import { Activity as ActivityIcon, CheckCircle2 } from 'lucide-vue-next';
import { useLeadActivityFormatting } from '../../Composables/useLeadActivityFormatting';
import { formatDateTime } from '@/shared/lib/formatters';
import type { LeadActivity } from '../../types';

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

interface Props {
    activities: Activity[];
}

const props = defineProps<Props>();

const { t } = useI18n();

const {
    formatActivityDescription,
    formatActivityTypeLabel,
    formatStatus,
    formatPriority
} = useLeadActivityFormatting();

const formatActivityContent = (activity: Activity): string => {
    // Map dashboard activity to LeadActivity structure
    const mappedActivity: LeadActivity = {
        id: activity.id,
        type: activity.activity_type === 'status_changed' ? 'status_change' :
            activity.activity_type === 'priority_changed' ? 'priority_change' :
                activity.activity_type,
        metadata: activity.metadata,
        old_value: activity.old_value || undefined,
        new_value: activity.new_value || undefined,
        created_at: activity.created_at,
        user: activity.user_id ? {
            id: activity.user_id,
            name: activity.user_name
        } : undefined
    };

    return formatActivityDescription(mappedActivity);
};

const formatActivityType = (type: string): string => {
    const mappedType = type === 'status_changed' ? 'status_change' :
        type === 'priority_changed' ? 'priority_change' :
            type;
    return formatActivityTypeLabel(mappedType);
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
    if (diffDays < 7) return t('leads.time.days_ago', { days: diffDays }, diffDays);
    return formatDateTime(dateString);
};
</script>

<template>
    <Card
        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm h-full flex flex-col">
        <CardHeader class="border-b border-border pb-4">
            <CardTitle
                class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                <ActivityIcon class="h-4 w-4 text-blue-600 dark:text-blue-500" />
                {{ t('leads.dashboard.activity_feed.title', 'Aktivitäts-Timeline') }}
            </CardTitle>
        </CardHeader>
        <CardContent class="flex-1 p-0 min-h-0">
            <ScrollArea class="h-[600px] p-6">
                <div v-if="activities.length === 0"
                    class="text-center text-muted-foreground py-12 text-sm font-medium uppercase tracking-wider">
                    {{ t('leads.dashboard.activity_feed.empty', 'Keine Aktivitäten gefunden') }}
                </div>
                <div v-else class="space-y-6">
                    <div v-for="activity in activities" :key="activity.id"
                        class="flex gap-4 relative pb-6 border-b border-border last:border-0 last:pb-0">
                        <div
                            class="flex-shrink-0 w-2 h-2 rounded-full bg-blue-500 mt-2 shadow-[0_0_8px_rgba(59,130,246,0.5)]">
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <Link v-if="activity.lead_id" :href="`/leads/${activity.lead_id}`"
                                            class="text-sm font-bold text-foreground hover:text-blue-500 transition-colors">
                                            {{ activity.lead_company_name || `Lead #${activity.lead_id}` }}
                                        </Link>
                                        <span v-else class="text-sm font-bold text-foreground">System</span>

                                        <Badge v-if="activity.lead_is_customer" variant="outline"
                                            class="text-[10px] font-bold uppercase tracking-wider border-green-500/20 bg-green-500/10 text-green-600 dark:text-green-400 px-1.5 py-0 h-5">
                                            <CheckCircle2 class="mr-1 h-3 w-3" />
                                            {{ t('leads.table.customer', 'Kunde') }}
                                        </Badge>
                                    </div>
                                    <p class="text-sm text-muted-foreground leading-snug break-words">
                                        {{ formatActivityContent(activity) }}
                                    </p>
                                </div>
                                <div
                                    class="text-[10px] font-bold text-muted-foreground uppercase tracking-wider whitespace-nowrap pt-1">
                                    {{ formatRelativeTime(activity.created_at) }}
                                </div>
                            </div>
                            <div class="mt-3 flex items-center gap-3">
                                <Badge v-if="activity.activity_type" variant="outline"
                                    class="text-[10px] font-bold uppercase tracking-wider border-border bg-muted/50 text-muted-foreground px-2 py-0.5 h-6">
                                    {{ formatActivityType(activity.activity_type) }}
                                </Badge>
                                <span v-if="activity.user_name && activity.user_name !== 'System'"
                                    class="text-xs font-medium text-muted-foreground">
                                    {{ t('leads.dashboard.activity_feed.by', 'von') }} {{ activity.user_name }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </ScrollArea>
        </CardContent>
    </Card>
</template>
