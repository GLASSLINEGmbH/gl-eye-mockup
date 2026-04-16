<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { FileText } from 'lucide-vue-next';
import { formatDateTime } from '@/shared/lib/formatters';
import { useI18n } from 'vue-i18n';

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

interface Props {
    importHistory: ImportHistoryItem[];
}

const props = defineProps<Props>();
const { t } = useI18n();

const formatImportStatus = (status: string): string => {
    return t(`leads.dashboard.import_history_section.status.${status}`, status);
};

const getImportStatusBadge = (status: string): 'default' | 'secondary' | 'destructive' => {
    if (status === 'completed') return 'default';
    if (status === 'failed') return 'destructive';
    return 'secondary';
};

const getImportStatusColor = (status: string): string => {
    if (status === 'completed') return 'bg-green-500';
    if (status === 'failed') return 'bg-red-500';
    return 'bg-yellow-500';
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
    if (diffMins < 60) return t('leads.time.minutes_ago', { count: diffMins }, `vor ${diffMins} Min.`);
    if (diffHours < 24) return t('leads.time.hours_ago', { count: diffHours }, `vor ${diffHours} Std.`);
    if (diffDays < 7) return t('leads.time.days_ago', { count: diffDays }, diffDays);
    return formatDateTime(dateString);
};

const formatDuration = (seconds: number | null | undefined): string => {
    if (!seconds) return '-';
    const totalSeconds = Math.round(seconds);
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const secs = totalSeconds % 60;
    
    if (hours > 0) {
        return `${hours}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }
    return `${minutes}:${secs.toString().padStart(2, '0')}`;
};
</script>

<template>
    <Card
        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl shadow-sm h-full flex flex-col">
        <CardHeader class="border-b border-border pb-4">
            <CardTitle
                class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">
                <FileText class="h-4 w-4 text-purple-600 dark:text-purple-500" />
                {{ t('leads.dashboard.import_history_section.title', 'Import-Historie') }}
            </CardTitle>
        </CardHeader>
        <CardContent class="flex-1 p-0 min-h-0">
            <ScrollArea class="h-[600px] p-6">
                <div v-if="importHistory.length === 0"
                    class="text-center text-muted-foreground py-12 text-sm font-medium uppercase tracking-wider">
                    {{ t('leads.dashboard.import_history_section.empty', 'Keine Imports gefunden') }}
                </div>
                <div v-else class="space-y-6">
                    <div v-for="importItem in importHistory" :key="importItem.id"
                        class="flex gap-4 relative pb-6 border-b border-border last:border-0 last:pb-0">
                        <div class="flex-shrink-0 w-2 h-2 rounded-full mt-2 shadow-sm"
                            :class="getImportStatusColor(importItem.status)"></div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 space-y-1">
                                    <p class="text-sm font-bold text-foreground">{{ importItem.title }}</p>
                                    <p class="text-xs font-medium text-muted-foreground tracking-wide uppercase">
                                        {{ importItem.processed_items }} / {{ importItem.total_items }} Sessions
                                    </p>
                                </div>
                                <Badge
                                    :variant="getImportStatusBadge(importItem.status) === 'secondary' ? 'outline' : 'default'"
                                    :class="[
                                        'text-[10px] font-bold uppercase tracking-wider px-1.5 py-0 h-5 border',
                                        importItem.status === 'completed' ? 'border-green-500/20 bg-green-500/10 text-green-600 dark:text-green-400' :
                                            importItem.status === 'failed' ? 'border-red-500/20 bg-red-500/10 text-red-600 dark:text-red-400' :
                                                'border-yellow-500/20 bg-yellow-500/10 text-yellow-600 dark:text-yellow-400'
                                    ]">
                                    {{ formatImportStatus(importItem.status) }}
                                </Badge>
                            </div>
                            <div
                                class="mt-3 grid grid-cols-2 lg:grid-cols-3 gap-2 text-[10px] font-bold text-muted-foreground uppercase tracking-wider">
                                <span>{{ t('leads.dashboard.import_history_section.started', 'Gestartet') }}: <span class="text-foreground/70">{{
                                    formatRelativeTime(importItem.started_at) }}</span></span>
                                <span v-if="importItem.completed_at">
                                    {{ t('leads.dashboard.import_history_section.ended', 'Ende') }}: <span class="text-foreground/70">{{
                                        formatRelativeTime(importItem.completed_at)
                                        }}</span>
                                </span>
                                <span v-if="importItem.duration_seconds">
                                    {{ t('leads.dashboard.import_history_section.duration', 'Dauer') }}: <span class="text-foreground/70">{{
                                        formatDuration(importItem.duration_seconds)
                                        }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </ScrollArea>
        </CardContent>
    </Card>
</template>
