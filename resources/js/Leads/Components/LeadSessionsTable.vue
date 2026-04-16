<script setup lang="ts">
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Database, Globe } from 'lucide-vue-next';
import type { LeadSession } from '../types';
import { formatDate } from '@/shared/lib/formatters';

const props = defineProps<{
    sessions: LeadSession[];
}>();

const formatLongDate = (date?: string) => {
    return formatDate(date);
};

const formatDuration = (seconds: number) => {
    const hours = Math.floor(seconds / 3600);
    const mins = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;

    const parts = [];
    parts.push(hours.toString().padStart(2, '0'));
    parts.push(mins.toString().padStart(2, '0'));
    parts.push(secs.toString().padStart(2, '0'));

    return parts.join(':');
};

const formatLanguage = (lang?: string) => {
    if (!lang) return '-';
    return lang.split('-')[0].toLowerCase();
};
</script>

<template>
    <Card
        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader class="border-b border-border bg-muted/50 dark:bg-white/5 pb-3 h-14 flex items-center">
            <CardTitle
                class="flex items-center pt-6 gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground">
                <Database class="h-4 w-4" />
                Importierte Sessions
            </CardTitle>
        </CardHeader>
        <CardContent class="p-0">
            <Table>
                <TableHeader class="bg-muted/50 dark:bg-white/5">
                    <TableRow class="border-border hover:bg-transparent">
                        <TableHead class="text-muted-foreground font-medium text-xs py-4 px-6">GUID</TableHead>
                        <TableHead class="text-muted-foreground font-medium text-xs">Start</TableHead>
                        <TableHead class="text-muted-foreground font-medium text-xs">Ende</TableHead>
                        <TableHead class="text-muted-foreground font-medium text-xs text-center">Visits</TableHead>
                        <TableHead class="text-muted-foreground font-medium text-xs">Dauer</TableHead>
                        <TableHead class="text-muted-foreground font-medium text-xs text-center">Sprache</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-if="sessions.length === 0" class="border-border">
                        <TableCell colspan="6" class="h-32 text-center text-muted-foreground font-medium italic">
                            Keine Sessions gefunden.
                        </TableCell>
                    </TableRow>
                    <TableRow v-for="session in sessions" :key="session.id"
                        class="border-border hover:bg-muted/50 transition-colors group">
                        <TableCell class="text-[10px] text-muted-foreground font-mono py-6 px-6 max-w-[200px] truncate"
                            :title="session.session_guid">
                            {{ session.session_guid || '-' }}
                        </TableCell>
                        <TableCell class="text-foreground font-medium text-sm whitespace-nowrap">
                            {{ formatLongDate(session.started_at) }}
                        </TableCell>
                        <TableCell class="text-muted-foreground text-sm">
                            -
                        </TableCell>
                        <TableCell class="text-center">
                            <span
                                class="inline-flex items-center justify-center px-3 py-1 rounded bg-muted/50 text-foreground text-xs font-bold border border-border min-w-[24px]">
                                {{ session.clicks }}
                            </span>
                        </TableCell>
                        <TableCell class="text-foreground font-mono text-xs font-bold whitespace-nowrap">
                            {{ formatDuration(session.duration_seconds) }}
                        </TableCell>
                        <TableCell class="text-center">
                            <span class="text-muted-foreground text-xs font-medium">
                                {{ formatLanguage(session.language) }}
                            </span>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </CardContent>
    </Card>
</template>
