<script setup lang="ts">
import { 
    History, 
    UserPlus, 
    ArrowRightLeft, 
    AlertTriangle, 
    FileText, 
    Bell, 
    Upload, 
    CheckCircle,
    Info,
    Settings
} from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import type { LeadActivity } from '../types';
import { useLeadActivityFormatting } from '../Composables/useLeadActivityFormatting';
import { formatDateTime } from '@/shared/lib/formatters';

const props = defineProps<{
    activities: LeadActivity[];
}>();

const { formatActivityDescription, formatActivityTypeLabel } = useLeadActivityFormatting();

const getIconForType = (type: string) => {
    switch (type) {
        case 'assignment':
        case 'assigned':
            return UserPlus;
        case 'status_changed':
        case 'status_change':
            return ArrowRightLeft; // or CheckCircle
        case 'priority_changed':
        case 'priority_change':
            return AlertTriangle;
        case 'note_updated':
        case 'note_created':
            return FileText;
        case 'reminder_updated':
        case 'reminder_created':
            return Bell;
        case 'file_uploaded':
            return Upload;
        case 'system':
            return Settings; // or Info
        default:
            return Info;
    }
};

const getBadgeVariant = (type: string) => {
     switch (type) {
        case 'status_changed':
        case 'status_change':
            return 'default'; // Primary color
        case 'priority_changed':
        case 'priority_change':
            return 'destructive'; // Red/Warning
        case 'assignment':
        case 'assigned':
            return 'secondary';
        default:
            return 'outline';
    }
}
</script>

<template>
    <Card
        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader class="border-b border-border bg-muted/50 dark:bg-white/5 pb-3 h-14 flex items-center">
            <CardTitle
                class="flex items-center pt-6 gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground">
                <History class="h-4 w-4" />
                Aktivitäten
            </CardTitle>
        </CardHeader>
        <CardContent class="pt-6 pb-6">
            <div v-if="activities && activities.length > 0" class="space-y-6">
                 <!-- Connector line container handling -->
                <div class="relative pl-2">
                     <div class="absolute top-0 bottom-0 left-[21px] w-px bg-border/50" ></div>

                    <div v-for="activity in activities" :key="activity.id"
                        class="relative flex gap-4 mb-6 last:mb-0 group">
                        
                        <!-- Icon Bubble -->
                        <div class="relative z-10 flex h-11 w-11 items-center justify-center rounded-full border border-border bg-background shadow-sm transition-transform group-hover:scale-110">
                            <component :is="getIconForType(activity.type)" class="h-5 w-5 text-muted-foreground" />
                        </div>

                        <!-- Content -->
                        <div class="flex-1 rounded-lg border border-border/50 bg-card p-4 shadow-sm transition-all hover:bg-muted/30">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <Badge :variant="getBadgeVariant(activity.type)" class="font-medium text-[10px] px-2 py-0.5 h-5">
                                        {{ formatActivityTypeLabel(activity.type) }}
                                    </Badge>
                                    <span v-if="activity.user" class="text-xs font-medium text-foreground">
                                        {{ activity.user.name }}
                                    </span>
                                </div>
                                <span class="text-xs text-muted-foreground whitespace-nowrap">
                                    {{ formatDateTime(activity.created_at) }}
                                </span>
                            </div>
                            
                            <div class="text-sm text-foreground/90 pl-1">
                                {{ formatActivityDescription(activity) }}
                            </div>
                            
                            <!-- Optional Metadata/Details expansion could go here -->
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="text-center text-muted-foreground py-12 flex flex-col items-center gap-3">
                 <div class="h-12 w-12 rounded-full bg-muted flex items-center justify-center">
                    <History class="h-6 w-6 opacity-50" />
                 </div>
                 <p>Keine Aktivitäten gefunden</p>
            </div>
        </CardContent>
    </Card>
</template>
