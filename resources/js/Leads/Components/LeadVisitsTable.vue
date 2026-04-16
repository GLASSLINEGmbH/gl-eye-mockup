<script setup lang="ts">
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Calendar, Link as LinkIcon, Clock, MoveRight, Layers, Tag, Database, ExternalLink } from 'lucide-vue-next';
import type { LeadVisit } from '../types';
import { formatDateTime } from '@/shared/lib/formatters';

const props = defineProps<{
    visits: LeadVisit[];
}>();

const formatDate = (date?: string) => {
    return formatDateTime(date);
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

const getMediumVariant = (medium?: string) => {
    if (!medium) return 'outline';
    if (medium === 'internal') return 'secondary';
    if (medium === 'organic') return 'outline';
    if (medium === 'paid') return 'destructive';
    return 'default';
};
</script>

<template>
    <Card
        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader class="border-b border-border bg-muted/50 dark:bg-white/5 pb-3 h-14 flex items-center">
            <CardTitle
                class="flex items-center pt-6 gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground">
                <Database class="h-4 w-4" />
                Seitenaufrufe
            </CardTitle>
        </CardHeader>
        <CardContent class="p-0">
            <Table>
                <TableHeader class="bg-muted/50 dark:bg-white/5">
                    <TableRow class="border-border hover:bg-transparent">
                        <TableHead
                            class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider py-4 min-w-[180px]">
                            <div class="flex items-center gap-2">
                                <Calendar class="h-3 w-3" />
                                Zeit
                            </div>
                        </TableHead>
                        <TableHead
                            class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider min-w-[250px]">
                            <div class="flex items-center gap-2">
                                <LinkIcon class="h-3 w-3" />
                                URL
                            </div>
                        </TableHead>
                        <TableHead class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider">
                            <div class="flex items-center gap-2">
                                <Clock class="h-3 w-3" />
                                Dauer
                            </div>
                        </TableHead>
                        <TableHead
                            class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider min-w-[200px]">
                            <div class="flex items-center gap-2">
                                <MoveRight class="h-3 w-3" />
                                Referer
                            </div>
                        </TableHead>
                        <TableHead
                            class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider text-center">
                            <div class="flex items-center gap-2 justify-center">
                                <Layers class="h-3 w-3" />
                                Medium
                            </div>
                        </TableHead>
                        <TableHead
                            class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider text-center">
                            <div class="flex items-center gap-2 justify-center">
                                <Tag class="h-3 w-3" />
                                Quelle
                            </div>
                        </TableHead>
                        <TableHead class="text-muted-foreground font-bold uppercase text-[10px] tracking-wider">
                            <div class="flex items-center gap-2">
                                <Database class="h-3 w-3" />
                                Session
                            </div>
                        </TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-if="visits.length === 0" class="border-border">
                        <TableCell colspan="7" class="h-32 text-center text-muted-foreground font-medium italic">
                            Keine Seitenaufrufe gefunden.
                        </TableCell>
                    </TableRow>
                    <TableRow v-for="visit in visits" :key="visit.id"
                        class="border-border hover:bg-muted/50 transition-colors group">
                        <TableCell class="text-foreground font-medium py-4">
                            {{ formatDate(visit.started_at) }}
                        </TableCell>
                        <TableCell class="max-w-[350px]">
                            <div class="flex items-center gap-2 group/link">
                                <span class="truncate text-muted-foreground text-xs" :title="visit.url">
                                    {{ visit.url || '-' }}
                                </span>
                                <a v-if="visit.url" :href="visit.url" target="_blank"
                                    class="text-muted-foreground hover:text-foreground transition-colors flex-shrink-0">
                                    <ExternalLink class="h-3 w-3" />
                                </a>
                            </div>
                        </TableCell>
                        <TableCell class="text-foreground font-mono text-xs font-bold">
                            {{ formatDuration(visit.duration_seconds) }}
                        </TableCell>
                        <TableCell class="max-w-[250px]">
                            <div class="flex items-center gap-2 group/link">
                                <span class="truncate text-muted-foreground text-[10px]" :title="visit.referer_url">
                                    {{ visit.referer_url || '-' }}
                                </span>
                                <a v-if="visit.referer_url" :href="visit.referer_url" target="_blank"
                                    class="text-muted-foreground hover:text-foreground transition-colors flex-shrink-0">
                                    <ExternalLink class="h-2.5 w-2.5" />
                                </a>
                            </div>
                        </TableCell>
                        <TableCell class="text-center">
                            <Badge v-if="visit.referer_medium" :variant="getMediumVariant(visit.referer_medium)"
                                class="text-[9px] font-bold uppercase px-1.5 py-0 rounded bg-muted/50 border-border text-muted-foreground">
                                {{ visit.referer_medium }}
                            </Badge>
                            <span v-else class="text-muted-foreground">-</span>
                        </TableCell>
                        <TableCell class="text-center">
                            <Badge v-if="visit.referer_source" variant="secondary"
                                class="text-[9px] font-bold uppercase px-1.5 py-0 rounded bg-muted/50 border-border text-muted-foreground">
                                {{ visit.referer_source }}
                            </Badge>
                            <span v-else class="text-muted-foreground">-</span>
                        </TableCell>
                        <TableCell class="text-[10px] text-muted-foreground font-mono italic max-w-[120px] truncate"
                            :title="visit.session_guid">
                            {{ visit.session_guid || '-' }}
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </CardContent>
    </Card>
</template>
