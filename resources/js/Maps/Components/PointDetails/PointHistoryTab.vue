<script setup lang="ts">
import { Button } from '@/shared/components/ui/button';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Badge } from '@/shared/components/ui/badge';
import { History, Calendar, User, Pencil, Briefcase, Users, Package, Trash2 } from 'lucide-vue-next';
import { formatDateTime } from '@/shared/lib/formatters';
import { useI18n } from 'vue-i18n';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const { t } = useI18n();

interface MapVisit {
    id: number;
    visited_at: string;
    user: { name: string };
    protocol?: string;
    external_participants?: string;
    industry?: string;
    box_given: boolean;
    box_types?: string[];
    type: string;
}

defineProps<{
    history: MapVisit[];
    stats: any;
    isLoading: boolean;
    pointType?: string;
}>();

const emit = defineEmits(['editVisit', 'deleteVisit']);

const page = usePage();
const isAdmin = computed(() => {
    const userRoles = (page.props.auth as any)?.user?.roles || [];
    return userRoles.some((role: any) => {
        const roleName = typeof role === 'string' ? role : role.name;
        return roleName === 'Admin' || roleName === 'Super Admin' || roleName === 'Administrator';
    });
});

const formatDate = (dateString: string | undefined) => {
    if (!dateString) return t('maps.status.never') || 'Never';
    return formatDateTime(dateString);
};
</script>

<template>
    <div v-if="isLoading" class="flex flex-col items-center justify-center p-16 space-y-4">
        <div
            class="h-10 w-10 animate-spin rounded-full border-2 border-blue-500 border-t-transparent shadow-[0_0_15px_rgba(59,130,246,0.3)]" />
        <p class="text-[10px] font-black uppercase tracking-widest text-blue-400/80 animate-pulse">
            {{ t('maps.history.syncing') }}</p>
    </div>

    <!-- Empty State -->
    <div v-else-if="history.length === 0" class="text-center py-20 px-10">
        <div class="relative inline-flex mb-6">
            <div class="absolute -inset-4 bg-blue-500/10 blur-2xl rounded-full"></div>
            <div
                class="relative h-20 w-20 rounded-3xl bg-zinc-900 border border-blue-500/20 flex items-center justify-center shadow-2xl shadow-blue-500/5">
                <History class="h-10 w-10 text-blue-500" />
            </div>
        </div>
        <h3 class="text-lg font-bold text-white/90 mb-2">{{ t('maps.history.no_records_title') }}</h3>
        <p class="text-zinc-500 text-sm max-w-xs mx-auto text-balance">{{ t('maps.history.no_records_description', {
            type: pointType || t('maps.types.point')
        }) }}</p>
    </div>

    <div v-else class="space-y-8 pb-4">
        <!-- Stats Overview -->
        <div v-if="stats" class="grid grid-cols-4 gap-3">
            <template
                v-for="(val, label) in { weekly: t('maps.periods.weekly'), monthly: t('maps.periods.monthly'), total: t('maps.periods.total'), average: t('maps.periods.average') }"
                :key="label">
                <div
                    class="relative group overflow-hidden px-4 py-5 rounded-2xl bg-zinc-900 border border-white/5 transition-all duration-300 hover:border-blue-500/30 shadow-xl">
                    <div
                        class="absolute -right-4 -bottom-4 h-12 w-12 bg-blue-500/5 rounded-full blur-xl group-hover:bg-blue-500/10 transition-colors">
                    </div>
                    <p class="text-[9px] text-zinc-500 font-bold uppercase tracking-[0.2em] mb-2">{{
                        val }}</p>
                    <p class="text-2xl font-black text-white/95" :class="label === 'total' ? 'text-blue-400' : ''">{{
                        stats[label] }}</p>
                </div>
            </template>
        </div>

        <!-- Timeline Section -->
        <div class="relative pl-2">
            <!-- Timeline Vertical Line -->
            <div
                class="absolute left-[2.5rem] top-4 bottom-4 w-px bg-gradient-to-b from-blue-500/50 via-zinc-800 to-transparent" />

            <ScrollArea class="h-[500px] pr-4">
                <div class="space-y-6 scroll-smooth pb-4">
                    <div v-for="visit in history" :key="visit.id" class="relative group">
                        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity z-20 flex gap-2">
                            <Button variant="ghost" size="icon"
                                class="h-8 w-8 rounded-full bg-zinc-800 hover:bg-blue-600 hover:text-white border border-white/5 shadow-lg"
                                @click.stop="emit('editVisit', visit)">
                                <Pencil class="h-3.5 w-3.5" />
                            </Button>

                            <Button v-if="isAdmin" variant="ghost" size="icon"
                                class="h-8 w-8 rounded-full bg-red-500/10 text-red-500 hover:bg-red-600 hover:text-white border border-red-500/20 shadow-lg"
                                @click.stop="emit('deleteVisit', visit)">
                                <Trash2 class="h-3.5 w-3.5" />
                            </Button>
                        </div>
                        
                        <!-- Timeline Dot -->
                        <div
                            class="absolute left-8 top-6 -translate-x-1/2 h-3 w-3 rounded-full border-[3px] border-zinc-950 bg-blue-500 z-10 shadow-[0_0_10px_rgba(59,130,246,0.5)] group-hover:scale-125 transition-transform duration-300" />

                        <!-- Content Card -->
                        <div
                            class="ml-16 p-6 rounded-2xl bg-zinc-900/80 border border-white/5 hover:border-blue-500/30 transition-all duration-300 shadow-xl relative overflow-hidden group-hover:bg-zinc-900">
                            
                            <!-- Subtle Blue Gradient Background on Hover -->
                            <div
                                class="absolute top-0 right-0 h-32 w-32 bg-gradient-to-bl from-blue-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500" />

                            <!-- Header: Type & Date -->
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <Badge variant="outline"
                                    class="px-3 py-1 text-[10px] font-bold uppercase tracking-widest bg-blue-500/10 border-blue-500/20 text-blue-300 ring-1 ring-blue-500/10">
                                    {{ visit.type?.replace('_', ' ') || t('maps.history.interaction') }}
                                </Badge>
                                <span class="text-[10px] text-zinc-500 font-bold tracking-widest flex items-center gap-2">
                                    <Calendar class="h-3 w-3" />
                                    {{ formatDate(visit.visited_at) }}
                                </span>
                            </div>

                            <!-- Protocol / Notes -->
                            <div v-if="visit.protocol" class="relative mb-5 z-10">
                                <div class="absolute left-0 top-1 bottom-1 w-0.5 bg-blue-500/30 rounded-full" />
                                <p class="text-sm text-zinc-300 pl-4 leading-relaxed whitespace-pre-wrap">{{
                                    visit.protocol }}</p>
                            </div>

                            <!-- Meta Info Grid -->
                            <div class="grid grid-cols-1 gap-3 relative z-10">
                                <!-- Industry -->
                                <div v-if="visit.industry" class="flex items-center gap-2 text-xs text-zinc-400">
                                    <Briefcase class="h-3.5 w-3.5 text-zinc-500" />
                                    <span>{{ visit.industry }}</span>
                                </div>

                                <!-- External Participants -->
                                <div v-if="visit.external_participants" class="flex items-center gap-2 text-xs text-zinc-400">
                                    <Users class="h-3.5 w-3.5 text-zinc-500" />
                                    <span class="truncate">{{ visit.external_participants }}</span>
                                </div>
                            </div>

                            <!-- Footer: Box Status & User -->
                            <div class="mt-6 pt-4 border-t border-white/5 flex flex-wrap items-center gap-4 relative z-10">

                                <!-- Box Status -->
                                <div v-if="visit.box_given"
                                    class="flex items-center gap-3 px-3 py-1.5 rounded-lg bg-emerald-500/10 border border-emerald-500/20">
                                    <Package class="h-3.5 w-3.5 text-emerald-500" />
                                    <div class="flex flex-col">
                                        <span class="text-[9px] font-black uppercase tracking-widest text-emerald-400 leading-none mb-0.5">
                                            {{ t('maps.history.box_delivered') }}
                                        </span>
                                        <div v-if="visit.box_types && visit.box_types.length > 0" class="flex gap-1">
                                             <span 
                                                v-for="bt in visit.box_types" 
                                                :key="bt"
                                                class="text-[9px] text-emerald-400/70"
                                            >
                                                {{ bt }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- User -->
                                <div
                                    class="ml-auto pl-4 flex items-center gap-2">
                                    <div class="flex flex-col items-end">
                                        <span class="text-[9px] font-bold text-zinc-600 uppercase tracking-wider">{{ t('maps.history.logged_by', { name: '' }).replace(':', '') }}</span>
                                        <span class="text-xs font-medium text-zinc-300">{{ visit.user?.name || t('maps.history.system') }}</span>
                                    </div>
                                    <div
                                        class="h-8 w-8 rounded-full bg-zinc-800 border border-white/5 flex items-center justify-center shadow-inner">
                                        <User class="h-4 w-4 text-blue-400" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ScrollArea>
        </div>
    </div>
</template>
