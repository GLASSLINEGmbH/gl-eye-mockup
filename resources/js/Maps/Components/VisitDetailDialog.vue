<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { router, usePage } from '@inertiajs/vue3';
import {
    Dialog, DialogContent, DialogTitle, DialogDescription,
} from '@/shared/components/ui/dialog';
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
import { Button } from '@/shared/components/ui/button';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Badge } from '@/shared/components/ui/badge';
import {
    Calendar, User, Users, FileText, Package, Building2, MapPin,
    ExternalLink, Edit, Loader2, Phone, Video, Handshake, Megaphone,
    ChevronRight, Clock, Trash2
} from 'lucide-vue-next';
import { formatDateTime } from '@/shared/lib/formatters';
import mapsApi from '@/Maps/api/mapsApi';
import { toast } from 'vue-sonner';
import { cn } from '@/shared/lib/utils';

const { t } = useI18n();

interface VisitableMarker {
    id: number;
    type: 'customer' | 'lead';
    lat: number;
    lng: number;
    assigned_user?: string;
}

interface VisitSummary {
    id: number;
    visited_at: string;
    visited_until: string | null;
    type: string;
    protocol: string | null;
}

interface VisitDetail {
    id: number;
    visited_at: string;
    visited_until: string | null;
    type: string;
    protocol: string | null;
    external_participants: string | null;
    box_given: boolean;
    box_types: string[];
    created_at: string;
    user: {
        id: number;
        name: string;
        email: string;
    };
    participants: Array<{
        id: number;
        name: string;
        email: string;
    }>;
    industry: {
        id: number;
        name: string;
    } | null;
    visitable: {
        id: number;
        type: 'customer' | 'lead';
        name: string | null;
        company: string | null;
        city: string | null;
        country: string | null;
        email: string | null;
        phone: string | null;
    };
}

const props = defineProps<{
    visitable: VisitableMarker | null;
    open: boolean;
}>();

const emit = defineEmits(['update:open', 'view-point', 'edit-visit']);

const isOpen = computed({
    get: () => props.open,
    set: (value) => emit('update:open', value)
});

const visitHistory = ref<VisitSummary[]>([]);
const currentVisitDetails = ref<VisitDetail | null>(null);
const selectedVisitId = ref<number | null>(null);
const isLoadingHistory = ref(false);
const isLoadingDetails = ref(false);
const isSliding = ref(false);
const isDeleting = ref(false);
const showDeleteConfirm = ref(false);

const page = usePage();
const isAdmin = computed(() => {
    const userRoles = (page.props.auth as any)?.user?.roles || [];
    return userRoles.some((role: string) => role === 'Admin' || role === 'Super Admin');
});

const visitTypeIcon = computed(() => {
    switch (currentVisitDetails.value?.type) {
        case 'on_site_visit': return Handshake;
        case 'phone_call': return Phone;
        case 'video_call': return Video;
        case 'trade_show': return Megaphone;
        default: return Calendar;
    }
});

const visitTypeLabel = computed(() => {
    if (!currentVisitDetails.value) return '';
    return t(`maps.visit_types.${currentVisitDetails.value.type}`) || currentVisitDetails.value.type;
});

const entityDisplayName = computed(() => {
    if (!currentVisitDetails.value) return '';
    const v = currentVisitDetails.value.visitable;
    return v.company || v.name || t('maps.unknown');
});

watch(() => props.visitable, async (newVisitable) => {
    if (newVisitable && props.open) {
        await loadVisitHistory();
    }
}, { immediate: true });

watch(() => props.open, async (isOpen) => {
    if (isOpen && props.visitable) {
        await loadVisitHistory();
    } else {
        // Reset state when closing
        visitHistory.value = [];
        currentVisitDetails.value = null;
        selectedVisitId.value = null;
    }
});

const loadVisitHistory = async () => {
    if (!props.visitable) return;
    
    isLoadingHistory.value = true;
    try {
        const response = await mapsApi.getHistory(props.visitable.id, props.visitable.type);
        visitHistory.value = response.data.recentVisits || [];
        
        // Load the most recent visit by default
        if (visitHistory.value.length > 0) {
            await loadVisitDetails(visitHistory.value[0].id, false);
        }
    } catch (error) {
        console.error('Failed to load visit history:', error);
        toast.error(t('common.error_loading'));
    } finally {
        isLoadingHistory.value = false;
    }
};

const loadVisitDetails = async (visitId: number, animate = true) => {
    if (selectedVisitId.value === visitId) return; // Already loaded
    
    if (animate) {
        isSliding.value = true;
        await new Promise(resolve => setTimeout(resolve, 150)); // Half of animation duration
    }
    
    isLoadingDetails.value = true;
    try {
        const response = await mapsApi.getVisitDetails(visitId);
        currentVisitDetails.value = response.data.visit;
        selectedVisitId.value = visitId;
    } catch (error) {
        console.error('Failed to load visit details:', error);
        toast.error(t('common.error_loading'));
    } finally {
        isLoadingDetails.value = false;
        if (animate) {
            await new Promise(resolve => setTimeout(resolve, 150));
            isSliding.value = false;
        }
    }
};

const handleEditVisit = () => {
    if (!currentVisitDetails.value) return;
    emit('edit-visit', currentVisitDetails.value);
};

const handleDeleteVisit = async () => {
    if (!currentVisitDetails.value || isDeleting.value) return;

    isDeleting.value = true;
    try {
        const response = await mapsApi.deleteVisit(currentVisitDetails.value.id);
        if (response.status === 200) {
            toast.success(t('common.deleted_successfully') || 'Visit deleted successfully');
            
            // Remove from local history
            const deletedId = currentVisitDetails.value.id;
            visitHistory.value = visitHistory.value.filter(v => v.id !== deletedId);
            
            // If we have other visits, load the next one, otherwise close/clear
            if (visitHistory.value.length > 0) {
                await loadVisitDetails(visitHistory.value[0].id, true);
            } else {
                currentVisitDetails.value = null;
                selectedVisitId.value = null;
            }

            // Notify parent to refresh map marker data (since last_visited might have changed)
            emit('view-point', { 
                id: props.visitable?.id, 
                type: props.visitable?.type,
                map_visited: response.data.map_visited,
                map_last_visited_at: response.data.map_last_visited_at,
                map_shape: response.data.map_shape
            });
        }
    } catch (error) {
        console.error('Failed to delete visit:', error);
        toast.error(t('common.error_deleting') || 'Failed to delete visit');
    } finally {
        isDeleting.value = false;
        showDeleteConfirm.value = false;
    }
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent
            class="sm:max-w-[900px] h-[85vh] bg-zinc-950/90 backdrop-blur-2xl border-white/10 shadow-[0_0_50px_-12px_rgba(0,0,0,0.5)] p-0 gap-0 overflow-hidden ring-1 ring-white/5 flex flex-col">
            
            <!-- Header -->
            <div class="relative px-6 py-6 border-b border-white/5 overflow-hidden shrink-0 z-20 bg-zinc-950/50 backdrop-blur-md">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-transparent opacity-50" />
                
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-5">
                        <div class="relative group">
                            <div class="absolute -inset-1 bg-gradient-to-r from-primary/50 to-primary/20 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                            <div class="relative p-4 rounded-2xl bg-zinc-900 border border-white/10 shadow-2xl flex items-center justify-center">
                                <component :is="visitTypeIcon" class="h-7 w-7 text-primary" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center gap-3">
                                <DialogTitle class="text-xl font-bold tracking-tight text-white/95">
                                    {{ isLoadingHistory ? t('common.loading') : (currentVisitDetails ? visitTypeLabel : t('maps.visit_history')) }}
                                </DialogTitle>
                                <Badge v-if="currentVisitDetails" variant="default"
                                    class="rounded-full px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider shadow-lg shadow-black/20 ring-1 ring-white/10">
                                    {{ currentVisitDetails.visitable.type === 'customer' ? t('maps.types.customer') : t('maps.types.lead') }}
                                </Badge>
                            </div>
                            
                            <DialogDescription class="flex items-center gap-2 text-zinc-400">
                                <Calendar class="h-3.5 w-3.5 text-zinc-500" />
                                <span class="text-xs font-medium">
                                    <template v-if="currentVisitDetails">
                                        {{ formatDateTime(currentVisitDetails.visited_at) }}
                                        <template v-if="currentVisitDetails.visited_until">
                                            - {{ formatDateTime(currentVisitDetails.visited_until).split(',')[1]?.trim() || formatDateTime(currentVisitDetails.visited_until) }}
                                        </template>
                                    </template>
                                    <template v-else>
                                        {{ visitHistory.length }} {{ t('maps.visits') }}
                                    </template>
                                </span>
                            </DialogDescription>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <template v-if="currentVisitDetails">
                                <Button 
                                    variant="outline" 
                                    size="sm"
                                    class="h-9 rounded-xl border-white/5 bg-white/5 hover:bg-primary hover:text-white transition-all duration-300 gap-2"
                                    @click="handleEditVisit"
                                >
                                    <Edit class="h-3.5 w-3.5" />
                                    <span class="text-xs font-bold uppercase tracking-wider">{{ t('common.edit') }}</span>
                                </Button>

                                <Button 
                                    v-if="isAdmin"
                                    variant="outline" 
                                    size="sm"
                                    class="h-9 w-9 rounded-xl border-white/5 bg-red-500/10 text-red-500 hover:bg-red-600 hover:text-white transition-all duration-300"
                                    :disabled="isDeleting"
                                    @click="showDeleteConfirm = true"
                                >
                                    <Loader2 v-if="isDeleting" class="h-3.5 w-3.5 animate-spin" />
                                    <Trash2 v-else class="h-3.5 w-3.5" />
                                </Button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="flex-1 flex min-h-0">
                <!-- Visit Timeline Sidebar -->
                <div class="w-80 border-r border-white/5 bg-black/20 flex flex-col">
                    <div class="p-4 border-b border-white/5">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('maps.visit_timeline') }}</h3>
                    </div>
                    <ScrollArea class="flex-1">
                        <div v-if="isLoadingHistory" class="flex items-center justify-center py-10">
                            <Loader2 class="h-6 w-6 animate-spin text-primary" />
                        </div>
                        <div v-else class="p-3 space-y-2">
                            <button
                                v-for="visit in visitHistory"
                                :key="visit.id"
                                @click="loadVisitDetails(visit.id)"
                                :class="cn(
                                    'w-full p-3 rounded-xl text-left transition-all duration-200',
                                    selectedVisitId === visit.id
                                        ? 'bg-primary/20 border-primary/50 shadow-lg shadow-primary/10'
                                        : 'bg-zinc-900/50 border-white/5 hover:bg-zinc-900/80 hover:border-white/10',
                                    'border'
                                )"
                            >
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-medium text-zinc-400">
                                        {{ formatDateTime(visit.visited_at) }}
                                    </span>
                                    <ChevronRight :class="cn('h-4 w-4 transition-transform', selectedVisitId === visit.id && 'text-primary')" />
                                </div>
                                <div class="text-sm font-medium text-white mb-1">
                                    {{ t(`maps.visit_types.${visit.type}`) || visit.type }}
                                </div>
                                <div v-if="visit.protocol" class="text-xs text-zinc-500 line-clamp-2">
                                    {{ visit.protocol }}
                                </div>
                            </button>
                        </div>
                    </ScrollArea>
                </div>

                <!-- Visit Details Content -->
                <ScrollArea class="flex-1 bg-black/20">
                    <div
                        :class="cn(
                            'transition-all duration-300',
                            isSliding && 'opacity-0 translate-x-4'
                        )"
                    >
                        <div v-if="isLoadingDetails" class="flex items-center justify-center py-20">
                            <Loader2 class="h-10 w-10 animate-spin text-primary" />
                        </div>

                        <div v-else-if="currentVisitDetails" class="p-6 space-y-6">
                            <!-- Customer/Lead Card -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">
                                    {{ currentVisitDetails.visitable.type === 'customer' ? t('maps.types.customer') : t('maps.types.lead') }}
                                </h3>
                                
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3">
                                        <Building2 class="h-5 w-5 text-zinc-500 shrink-0" />
                                        <span class="text-base font-semibold text-white">{{ entityDisplayName }}</span>
                                    </div>
                                    
                                    <div v-if="currentVisitDetails.visitable.city || currentVisitDetails.visitable.country" class="flex items-center gap-3">
                                        <MapPin class="h-4 w-4 text-zinc-500 shrink-0" />
                                        <span class="text-sm text-zinc-400">
                                            {{ currentVisitDetails.visitable.city }}{{ currentVisitDetails.visitable.country ? `, ${currentVisitDetails.visitable.country}` : '' }}
                                        </span>
                                    </div>

                                    <!-- Responsible User (from Map Point) -->
                                    <div v-if="visitable?.assigned_user" class="flex items-center gap-3">
                                        <User class="h-4 w-4 text-zinc-500 shrink-0" />
                                        <span class="text-sm text-zinc-400">
                                            Zuständig: <span class="text-white font-medium">{{ visitable.assigned_user }}</span>
                                        </span>
                                    </div>

                                    <!-- Contact Information -->
                                    <div v-if="currentVisitDetails.visitable.phone || currentVisitDetails.visitable.email" class="pt-2 border-t border-white/5 space-y-2">
                                        <div v-if="currentVisitDetails.visitable.phone" class="flex items-center gap-3">
                                            <Phone class="h-4 w-4 text-zinc-500 shrink-0" />
                                            <a :href="`tel:${currentVisitDetails.visitable.phone}`" class="text-sm text-zinc-300 hover:text-primary transition-colors">
                                                {{ currentVisitDetails.visitable.phone }}
                                            </a>
                                        </div>
                                        <div v-if="currentVisitDetails.visitable.email" class="flex items-center gap-3">
                                            <svg class="h-4 w-4 text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <a :href="`mailto:${currentVisitDetails.visitable.email}`" class="text-sm text-zinc-300 hover:text-primary transition-colors">
                                                {{ currentVisitDetails.visitable.email }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Protocol/Notes -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('maps.visit.protocol') }}</h3>
                                </div>
                                <p v-if="currentVisitDetails.protocol" class="text-sm text-zinc-300 leading-relaxed whitespace-pre-wrap">{{ currentVisitDetails.protocol }}</p>
                                <p v-else class="text-sm text-zinc-500 italic">{{ t('maps.visit.no_protocol') || 'No protocol notes recorded' }}</p>
                            </div>

                            <!-- Participants -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Internal Participants -->
                                <div v-if="currentVisitDetails.participants.length > 0" class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                    <div class="flex items-center gap-2">
                                        <Users class="h-4 w-4 text-zinc-500 shrink-0" />
                                        <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400 break-words min-w-0">{{ t('maps.visit.internal_participants') }}</h3>
                                    </div>
                                    <div class="space-y-2">
                                        <div v-for="participant in currentVisitDetails.participants" :key="participant.id"
                                            class="flex items-center gap-3 p-2 rounded-lg bg-white/5 overflow-hidden">
                                            <User class="h-4 w-4 text-primary shrink-0" />
                                            <span class="text-sm text-white break-words min-w-0">{{ participant.name }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- External Participants -->
                                <div v-if="currentVisitDetails.external_participants" class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                    <div class="flex items-center gap-2">
                                        <Users class="h-4 w-4 text-zinc-500 shrink-0" />
                                        <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400 break-words min-w-0">{{ t('maps.visit.external_participants') }}</h3>
                                    </div>
                                    <p class="text-sm text-zinc-300 break-words">{{ currentVisitDetails.external_participants }}</p>
                                </div>
                            </div>

                            <!-- Materials Given -->
                            <div v-if="currentVisitDetails.box_given" class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <div class="flex items-center gap-2">
                                    <Package class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('maps.visit.materials_given') }}</h3>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <Badge v-for="boxType in currentVisitDetails.box_types" :key="boxType" variant="secondary"
                                        class="rounded-full">
                                        {{ boxType }}
                                    </Badge>
                                </div>
                            </div>

                            <!-- Visit Metadata -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('maps.visit.details') }}</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-zinc-500 text-xs uppercase tracking-wider">{{ t('maps.visit.created_by') }}</span>
                                        <span class="text-white font-medium break-words">{{ currentVisitDetails.user.name }}</span>
                                    </div>
                                    <div v-if="currentVisitDetails.industry" class="flex flex-col gap-1">
                                        <span class="text-zinc-500 text-xs uppercase tracking-wider">{{ t('maps.visit.industry') }}</span>
                                        <span class="text-white font-medium break-words">{{ currentVisitDetails.industry.name }}</span>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-zinc-500 text-xs uppercase tracking-wider">{{ t('maps.visit.created_at') || 'Created' }}</span>
                                        <span class="text-white font-medium break-words">{{ formatDateTime(currentVisitDetails.created_at) }}</span>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-zinc-500 text-xs uppercase tracking-wider">{{ t('maps.visit.visit_date') || 'Visit Date' }}</span>
                                        <span class="text-white font-medium break-words">{{ formatDateTime(currentVisitDetails.visited_at) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </ScrollArea>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4.5 border-t border-white/5 bg-black/40 flex items-center justify-between shadow-[0_-10px_30px_rgba(0,0,0,0.5)] z-20 shrink-0">
                <Button variant="ghost" @click="isOpen = false"
                    class="h-10 px-6 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 hover:text-white hover:bg-white/5">
                    {{ t('common.close') }}
                </Button>
                
                <div class="flex items-center gap-3">
                    <Button v-if="visitable" variant="default"
                        class="h-10 px-6 rounded-xl gap-2 bg-primary hover:bg-primary/90 text-white shadow-lg shadow-primary/20"
                        @click="router.visit(`/${visitable.type}s/${visitable.id}`)">
                        <ExternalLink class="h-4 w-4" />
                        {{ visitable.type === 'customer' ? 'Zum Kunden' : 'Zum Lead' }}
                    </Button>

                    <Button v-if="currentVisitDetails" variant="outline" @click="handleEditVisit"
                        class="h-10 px-6 rounded-xl gap-2">
                        <Edit class="h-4 w-4" />
                        {{ t('maps.actions.edit_visit') }}
                    </Button>
                </div>
            </div>
        </DialogContent>
    </Dialog>

    <!-- Delete Confirmation Dialog -->
    <AlertDialog v-model:open="showDeleteConfirm">
        <AlertDialogContent class="bg-zinc-950/90 backdrop-blur-2xl border-white/10 shadow-2xl ring-1 ring-white/5 sm:max-w-[400px]">
            <AlertDialogHeader>
                <AlertDialogTitle class="text-xl font-bold text-white/90 tracking-tight">
                    {{ t('common.confirm_delete') || 'Bist du sicher?' }}
                </AlertDialogTitle>
                <AlertDialogDescription class="text-zinc-400 text-sm leading-relaxed mt-2">
                    {{ t('maps.messages.delete_visit_confirm') || 'Dieser Besuch wird unwiderruflich aus dem System gelöscht.' }}
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter class="mt-6 gap-3">
                <AlertDialogCancel @click="showDeleteConfirm = false" class="rounded-xl border-white/5 bg-white/5 text-zinc-400 hover:bg-white/10 hover:text-white transition-all duration-300">
                    {{ t('common.cancel') || 'Abbrechen' }}
                </AlertDialogCancel>
                <AlertDialogAction @click="handleDeleteVisit" :disabled="isDeleting" class="rounded-xl bg-red-600 text-white hover:bg-red-700 shadow-lg shadow-red-900/20 transition-all duration-300 gap-2 border-none">
                    <Loader2 v-if="isDeleting" class="h-4 w-4 animate-spin" />
                    <Trash2 v-else class="h-4 w-4" />
                    {{ t('common.delete') || 'Löschen' }}
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
