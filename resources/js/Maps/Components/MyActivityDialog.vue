<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Dialog, DialogContent, DialogDescription, DialogTitle } from '@/shared/components/ui/dialog';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import { Badge } from '@/shared/components/ui/badge';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { TrendingUp, Calendar, Users, MapPin, Loader2, Link, Building2, ChevronDown, Globe } from 'lucide-vue-next';
import axios from 'axios';
import { format } from 'date-fns';

interface Props {
    open: boolean;
    userId?: number | null;
    userName?: string | null;
    dateRange?: any;
    mode?: 'user' | 'global';
    isExternal?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    mode: 'user',
    isExternal: false
});
const emit = defineEmits(['update:open']);
const { t } = useI18n();

const activityData = ref<any>(null);
const visitsList = ref<any[]>([]);
const pagination = ref<any>(null);
const isLoading = ref(false);
const isLoadingMore = ref(false);

const loadActivity = async (reset = true) => {
    if (reset) {
        isLoading.value = true;
    } else {
        isLoadingMore.value = true;
    }

    try {
        let url = '';
        const params: any = {};

        if (props.mode === 'global') {
            url = '/maps/global-activity';
            params.is_external = props.isExternal;
        } else {
            url = props.userId 
                ? `/maps/my-activity/${props.userId}`
                : '/maps/my-activity';
        }
            
        if (props.dateRange) {
            if (props.dateRange.start && props.dateRange.end) {
                params.start = props.dateRange.start;
                params.end = props.dateRange.end;
            } else if (props.dateRange.preset && props.dateRange.preset !== 'custom') {
                params.preset = props.dateRange.preset;
            }
        }

        if (!reset && pagination.value) {
            params.page = pagination.value.current_page + 1;
        } else {
            params.page = 1;
        }
            
        const response = await axios.get(url, { params });
        
        if (reset) {
            activityData.value = response.data;
            visitsList.value = response.data.recent_visits || [];
        } else {
            // Append new visits
            visitsList.value = [...visitsList.value, ...(response.data.recent_visits || [])];
            
            // Update stats/charts only if needed, but primarily we care about pagination info here
           if (activityData.value) {
                activityData.value.pagination = response.data.pagination;
           }
        }
        pagination.value = response.data.pagination;

    } catch (error) {
        console.error('Failed to load activity:', error);
    } finally {
        isLoading.value = false;
        isLoadingMore.value = false;
    }
};

const loadMore = () => {
    if (pagination.value && pagination.value.current_page < pagination.value.last_page) {
        loadActivity(false);
    }
};

watch(() => props.open, (isOpen) => {
    if (isOpen) loadActivity(true);
});

// Watch userId change if dialog is already open
watch(() => props.userId, () => {
    if (props.open && props.mode === 'user') loadActivity(true);
});

watch(() => props.dateRange, () => {
    if (props.open) loadActivity(true);
}, { deep: true });

const stats = computed(() => activityData.value?.stats);
const recentVisits = computed(() => visitsList.value);
const visitTypes = computed(() => activityData.value?.visit_types_breakdown || []);
const topCustomers = computed(() => activityData.value?.top_customers || []);
const topLeads = computed(() => activityData.value?.top_leads || []);

const hasMore = computed(() => {
    return pagination.value && pagination.value.current_page < pagination.value.last_page;
});

const getTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        'on_site_visit': t('maps.visit.types.on_site_visit') || 'On-Site Visit',
        'telephone': t('maps.visit.types.telephone') || 'Telephone',
        'online_meeting': t('maps.visit.types.online_meeting') || 'Online Meeting',
        'email': t('maps.visit.types.email') || 'Email',
        'other': t('maps.visit.types.other') || 'Other',
    };
    return labels[type] || type;
};

const formatDate = (date: string) => {
    try {
        return format(new Date(date), 'dd.MM.yyyy HH:mm');
    } catch (e) {
        return date;
    }
};

const dialogTitle = computed(() => {
    if (props.mode === 'global') {
        const type = props.isExternal ? 'External' : 'Internal'; // Should be translated
        return `${t('maps.global_activity') || 'Global Activity'} (${type})`;
    }
    if (props.userName) {
        return `${props.userName} - ${t('maps.my_activity')}`;
    }
    return t('maps.my_activity') || 'My Activity';
})
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-[900px] h-[85vh] bg-zinc-950/90 backdrop-blur-2xl border-white/10 p-0 overflow-hidden flex flex-col gap-0">
            <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between shrink-0">
                <DialogTitle class="text-xl font-bold text-white flex items-center gap-2">
                    <Globe v-if="mode === 'global'" class="w-5 h-5 text-indigo-400" />
                    <TrendingUp v-else class="w-5 h-5 text-indigo-400" />
                    <span>{{ dialogTitle }}</span>
                </DialogTitle>
                <DialogDescription class="sr-only">
                    {{ t('maps.my_activity') }} - {{ t('maps.tabs.overview') }}
                </DialogDescription>
                <div v-if="stats" class="text-xs font-mono text-zinc-500">
                    {{ stats.total_visits }} {{ t('maps.total_visits') || 'Total Visits' }}
                </div>
            </div>
            
            <div v-if="isLoading" class="flex-1 flex items-center justify-center">
                <Loader2 class="w-8 h-8 text-indigo-500 animate-spin" />
            </div>

            <Tabs v-else default-value="overview" class="flex-1 flex flex-col min-h-0">
                <div class="px-6 py-2 border-b border-white/5 bg-white/5">
                    <TabsList class="bg-black/20 border border-white/5">
                        <TabsTrigger value="overview" class="text-xs uppercase tracking-wider font-bold data-[state=active]:bg-indigo-500/20 data-[state=active]:text-indigo-300">
                            {{ t('maps.tabs.overview') || 'Overview' }}
                        </TabsTrigger>
                        <TabsTrigger value="timeline" class="text-xs uppercase tracking-wider font-bold data-[state=active]:bg-indigo-500/20 data-[state=active]:text-indigo-300">
                            {{ t('maps.tabs.timeline') || 'Timeline' }}
                        </TabsTrigger>
                        <TabsTrigger value="analytics" class="text-xs uppercase tracking-wider font-bold data-[state=active]:bg-indigo-500/20 data-[state=active]:text-indigo-300">
                            {{ t('maps.tabs.analytics') || 'Analytics' }}
                        </TabsTrigger>
                    </TabsList>
                </div>
                
                <div class="flex-1 min-h-0 bg-transparent flex flex-col">
                    <TabsContent value="overview" class="flex-1 min-h-0 mt-0">
                        <ScrollArea class="h-full">
                            <div class="p-6 space-y-6">
                                <!-- Stats Grid -->
                                <div v-if="stats" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-indigo-500/10 to-purple-600/5 border border-indigo-500/20">
                                        <div class="text-[10px] uppercase tracking-widest text-zinc-500 font-bold mb-1">{{ t('maps.stats.total_visits') || 'Total Visits' }}</div>
                                        <div class="text-3xl font-black text-indigo-400">{{ stats.total_visits }}</div>
                                    </div>
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-500/10 to-teal-600/5 border border-emerald-500/20">
                                        <div class="text-[10px] uppercase tracking-widest text-zinc-500 font-bold mb-1">{{ t('maps.stats.this_month') || 'This Month' }}</div>
                                        <div class="text-3xl font-black text-emerald-400">{{ stats.monthly_visits }}</div>
                                    </div>
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-blue-500/10 to-cyan-600/5 border border-blue-500/20">
                                        <div class="text-[10px] uppercase tracking-widest text-zinc-500 font-bold mb-1">{{ t('maps.stats.unique_customers') || 'Unique Customers' }}</div>
                                        <div class="text-3xl font-black text-blue-400">{{ stats.unique_customers }}</div>
                                    </div>
                                    <div class="p-4 rounded-xl bg-gradient-to-br from-orange-500/10 to-red-600/5 border border-orange-500/20">
                                        <div class="text-[10px] uppercase tracking-widest text-zinc-500 font-bold mb-1">{{ t('maps.stats.unique_leads') || 'Unique Leads' }}</div>
                                        <div class="text-3xl font-black text-orange-400">{{ stats.unique_leads }}</div>
                                    </div>
                                </div>

                                <!-- Recent Activity Preview -->
                                <div class="space-y-4">
                                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                                        <Calendar class="w-4 h-4 text-zinc-500" />
                                        {{ t('maps.recent_activity') || 'Recent Activity' }}
                                    </h3>
                                    <div class="space-y-3">
                                        <div v-for="visit in recentVisits.slice(0, 5)" :key="visit.id" 
                                            class="flex items-start gap-4 p-4 rounded-xl bg-white/5 border border-white/5 hover:border-white/10 transition-colors">
                                            <div class="p-2 rounded-lg bg-zinc-900 border border-white/10 shrink-0">
                                                <component :is="visit.visitable_type.includes('Customer') ? Building2 : Users" class="w-4 h-4 text-zinc-400" />
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between mb-1">
                                                    <div class="flex items-center gap-2 min-w-0">
                                                        <div class="text-sm font-bold text-white truncate">{{ visit.visitable_name }}</div>
                                                        <Badge v-if="mode === 'global' && visit.user_name" variant="secondary" class="shrink-0 text-[10px] bg-indigo-500/10 text-indigo-300 border-indigo-500/20 px-1.5 py-0">
                                                            {{ visit.user_name }}
                                                        </Badge>
                                                    </div>
                                                    <div class="text-xs text-zinc-500 font-mono shrink-0 ml-2">{{ formatDate(visit.visited_at) }}</div>
                                                </div>
                                                <div class="flex items-center gap-2 text-xs text-zinc-400 mb-2">
                                                    <Badge variant="outline" class="text-[10px] px-1.5 py-0 h-4 border-white/10 bg-white/5">{{ getTypeLabel(visit.visit_type) }}</Badge>
                                                    <span v-if="visit.visitable_city" class="flex items-center gap-1">
                                                        <MapPin class="w-3 h-3" /> {{ visit.visitable_city }}
                                                    </span>
                                                </div>
                                                    <div class="rounded-xl border border-white/10 bg-black/20 px-3 py-2">
                                                        <div class="mb-1 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                                                        {{ t('maps.visit.protocol') || 'Protocol' }}
                                                    </div>
                                                    <p class="text-sm text-zinc-300 whitespace-pre-line line-clamp-3">
                                                        {{ visit.protocol || (t('maps.visit.no_protocol') || 'No protocol recorded.') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ScrollArea>
                    </TabsContent>
                    
                    <TabsContent value="timeline" class="flex-1 min-h-0 mt-0">
                        <ScrollArea class="h-full">
                            <div class="p-6 space-y-4">
                                <div v-for="visit in recentVisits" :key="visit.id" 
                                    class="flex gap-4 group">
                                    <div class="flex flex-col items-center">
                                        <div class="w-2 h-2 rounded-full bg-indigo-500 ring-4 ring-indigo-500/20 group-hover:bg-indigo-400 transition-colors"></div>
                                        <div class="w-px h-full bg-white/10 my-2 group-last:hidden"></div>
                                    </div>
                                    <div class="flex-1 pb-8">
                                        <div class="p-4 rounded-xl bg-white/5 border border-white/5 hover:bg-white/[0.07] transition-all">
                                            <div class="flex items-start justify-between gap-4 mb-2">
                                                <div>
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <div class="text-base font-bold text-white">{{ visit.visitable_name }}</div>
                                                        <Badge v-if="mode === 'global' && visit.user_name" variant="secondary" class="text-[10px] bg-indigo-500/10 text-indigo-300 border-indigo-500/20">
                                                            {{ visit.user_name }}
                                                        </Badge>
                                                    </div>
                                                    <div class="text-xs text-zinc-500 font-mono">{{ formatDate(visit.visited_at) }}</div>
                                                </div>
                                                <Badge :class="{
                                                    'bg-indigo-500/20 text-indigo-300 border-indigo-500/30': visit.visit_type === 'on_site_visit',
                                                    'bg-emerald-500/20 text-emerald-300 border-emerald-500/30': visit.visit_type === 'telephone',
                                                    'bg-purple-500/20 text-purple-300 border-purple-500/30': visit.visit_type === 'online_meeting',
                                                    'bg-amber-500/20 text-amber-300 border-amber-500/30': visit.visit_type === 'email',
                                                }">{{ getTypeLabel(visit.visit_type) }}</Badge>
                                            </div>
                                            <div class="space-y-3">
                                                <div class="rounded-xl border border-white/10 bg-black/20 px-4 py-3">
                                                    <div class="mb-2 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                                                        {{ t('maps.protocol') || 'Protocol' }}
                                                    </div>
                                                    <p class="text-sm text-zinc-300 leading-relaxed whitespace-pre-line">
                                                        {{ visit.protocol || (t('maps.no_protocol_recorded') || 'No protocol recorded.') }}
                                                    </p>
                                                </div>
                                                
                                                <div class="flex flex-wrap gap-2">
                                                    <Badge v-if="visit.industry_name" variant="secondary" class="bg-zinc-800 text-zinc-400 text-[10px]">
                                                        {{ visit.industry_name }}
                                                    </Badge>
                                                    <Badge v-if="visit.box_given" variant="secondary" class="bg-amber-500/10 text-amber-400 border-amber-500/20 text-[10px]">
                                                        📦 Box Given
                                                    </Badge>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Load More Button -->
                                <div v-if="hasMore" class="flex justify-center pt-4 pb-8">
                                    <Button 
                                        variant="outline" 
                                        class="border-white/10 bg-white/5 hover:bg-white/10 text-zinc-300"
                                        :disabled="isLoadingMore"
                                        @click="loadMore"
                                    >
                                        <Loader2 v-if="isLoadingMore" class="w-4 h-4 mr-2 animate-spin" />
                                        <ChevronDown v-else class="w-4 h-4 mr-2" />
                                        Load More Activity
                                    </Button>
                                </div>
                            </div>
                        </ScrollArea>
                    </TabsContent>
                    
                    <TabsContent value="analytics" class="flex-1 min-h-0 mt-0">
                        <ScrollArea class="h-full">
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Visit Types -->
                                <div class="p-5 rounded-2xl bg-white/5 border border-white/5">
                                    <h3 class="text-sm font-bold text-white mb-4">{{ t('maps.visit_type_distribution') || 'Visit Types Distribution' }}</h3>
                                    <div class="space-y-3">
                                        <div v-for="type in visitTypes" :key="type.type" class="space-y-1">
                                            <div class="flex justify-between text-xs">
                                                <span class="text-zinc-400">{{ getTypeLabel(type.type) }}</span>
                                                <span class="text-white font-mono">{{ type.count }}</span>
                                            </div>
                                            <div class="h-1.5 w-full bg-zinc-800 rounded-full overflow-hidden">
                                                <div class="h-full bg-indigo-500" :style="{ width: `${(type.count / stats.total_visits) * 100}%` }"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Top Customers -->
                                <div class="p-5 rounded-2xl bg-white/5 border border-white/5">
                                    <h3 class="text-sm font-bold text-white mb-4">{{ t('maps.top_customers') || 'Your Top Customers' }}</h3>
                                    <div class="space-y-3">
                                        <div v-for="(customer, index) in topCustomers" :key="customer.id" 
                                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/5 transition-colors">
                                            <div class="w-6 h-6 rounded-full bg-zinc-800 flex items-center justify-center text-[10px] font-bold text-zinc-400">
                                                {{ Number(index) + 1 }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-white truncate">{{ customer.name }}</div>
                                                <div class="text-xs text-zinc-500">{{ customer.city }}</div>
                                            </div>
                                            <div class="text-xs font-bold text-indigo-400">{{ customer.visit_count }} visits</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Top Leads -->
                                <div class="p-5 rounded-2xl bg-white/5 border border-white/5">
                                    <h3 class="text-sm font-bold text-white mb-4">{{ t('maps.top_leads') || 'Your Top Leads' }}</h3>
                                    <div class="space-y-3">
                                        <div v-for="(lead, index) in topLeads" :key="lead.id"
                                            class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/5 transition-colors">
                                            <div class="w-6 h-6 rounded-full bg-zinc-800 flex items-center justify-center text-[10px] font-bold text-zinc-400">
                                                {{ Number(index) + 1 }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-white truncate">{{ lead.name }}</div>
                                                <div class="text-xs text-zinc-500">{{ lead.city }}</div>
                                            </div>
                                            <div class="text-xs font-bold text-cyan-400">{{ lead.visit_count }} visits</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ScrollArea>
                    </TabsContent>
                </div>
            </Tabs>
        </DialogContent>
    </Dialog>
</template>
