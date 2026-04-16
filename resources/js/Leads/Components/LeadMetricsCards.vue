<script setup lang="ts">
import { Activity, MousePointer2, Clock } from 'lucide-vue-next';
import { Card, CardContent } from '@/shared/components/ui/card';
import type { LeadMetrics } from '../types';

defineProps<{
    metrics: LeadMetrics;
}>();
</script>

<template>
    <div class="grid gap-4 md:grid-cols-3">
        <!-- Sessions gesamt -->
        <Card
            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
            <CardContent class="p-6 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-muted-foreground">Sessions gesamt</p>
                    <p class="mt-2 text-3xl font-bold text-foreground">{{ metrics.total_sessions }}</p>
                </div>
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">
                    <Activity class="h-6 w-6" />
                </div>
            </CardContent>
        </Card>

        <!-- Besuchte Seiten -->
        <Card
            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
            <CardContent class="p-6 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-muted-foreground">Besuchte Seiten</p>
                    <p class="mt-2 text-3xl font-bold text-foreground">{{ metrics.total_visits }}</p>
                </div>
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-200 dark:border-purple-500/20">
                    <MousePointer2 class="h-6 w-6" />
                </div>
            </CardContent>
        </Card>

        <!-- Gesamtdauer -->
        <Card
            class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
            <CardContent class="p-6 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-muted-foreground">Gesamtdauer</p>
                    <p class="mt-2 text-3xl font-bold text-foreground">{{ metrics.total_duration_formatted }}</p>
                </div>
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                    <Clock class="h-6 w-6" />
                </div>
            </CardContent>
        </Card>
    </div>
</template>
