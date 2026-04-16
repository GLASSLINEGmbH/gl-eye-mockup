<script setup lang="ts">
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import { ArrowLeft, Ban, Building2 } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
import LeadStatusDropdown from './LeadStatusDropdown.vue';
import type { LeadData } from '../types';

defineProps<{
    lead: LeadData;
}>();

const priorityConfig = (priority: string) => {
    const configs: Record<string, any> = {
        low: { label: 'Niedrig', variant: 'secondary' },
        medium: { label: 'Mittel', variant: 'default', class: 'bg-orange-500/20 text-orange-400 border-orange-500/30' },
        high: { label: 'Hoch', variant: 'destructive', class: 'bg-red-500/20 text-red-400 border-red-500/30' },
        very_high: { label: 'Sehr hoch', variant: 'destructive', class: 'bg-red-800/40 text-red-100 border-red-800/50' },
    };
    return configs[(priority || 'low').toLowerCase()] || { label: priority, variant: 'outline' };
};
</script>

<template>
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-6">
            <Link href="/leads">
                <Button variant="ghost" size="sm" class="text-zinc-400 hover:text-white hover:bg-white/5 gap-1.5 px-2">
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span class="text-xs font-semibold">Zurück</span>
                </Button>
            </Link>

            <div class="flex items-center gap-4">
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-zinc-900 border border-white/10 ring-1 ring-white/5 shadow-inner">
                    <Building2 class="h-7 w-7 text-zinc-400" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white mb-1.5">{{ lead.company_name || '-' }}</h1>
                    <div class="flex items-center gap-2">
                        <!-- Status Dropdown -->
                        <LeadStatusDropdown :model-value="lead.status" :lead-id="lead.id"
                            @update:model-value="lead.status = $event" />

                        <div class="h-3 w-px bg-zinc-800 mx-1"></div>

                        <!-- Priority Badge -->
                        <Badge variant="outline"
                            :class="['px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider', priorityConfig(lead.priority).class]">
                            {{ priorityConfig(lead.priority).label }}
                        </Badge>

                        <!-- Blocked Badge -->
                        <Badge v-if="lead.is_blocked" variant="destructive"
                            class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-red-500/10 text-red-500 border-red-500/20">
                            <Ban class="mr-1 h-3 w-3" />
                            Blockiert
                        </Badge>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

