<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import axios from 'axios';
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
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/shared/components/ui/tabs';
import {
    MapPin, Building2, User, History, Landmark, ClipboardList,
    Plus, CheckCircle2, Clock, X, ArrowLeft, Calendar as CalendarIcon, Loader2, BookmarkCheck,
    Box, BookOpen, Megaphone, ShoppingBag, LayoutGrid, Search, Trash2
} from 'lucide-vue-next';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/shared/components/ui/command';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/shared/components/ui/popover';
import { cn } from '@/shared/lib/utils';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Input } from '@/shared/components/ui/input';
import { Checkbox } from '@/shared/components/ui/checkbox';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/shared/components/ui/form';
import type { MapPoint, Industry } from '@/Maps/Types/MapPoint';
import { formatDateTime } from '@/shared/lib/formatters';
import { formatDateTimeISO } from '@/shared/lib/dateUtils';
import { toast } from 'vue-sonner';
import mapsApi from '@/Maps/api/mapsApi';
import { useVisitForm } from '@/Maps/Composables/useVisitForm';

import PointOverviewTab from './PointDetails/PointOverviewTab.vue';
import PointHistoryTab from './PointDetails/PointHistoryTab.vue';
import PointBusinessTab from './PointDetails/PointBusinessTab.vue';
import VisitForm from './PointDetails/VisitForm.vue';

const { t } = useI18n();

const props = defineProps<{
    point: MapPoint | null;
    open: boolean;
    industries?: Industry[];
    users?: { id: number; name: string }[];
}>();

const emit = defineEmits(['update:open', 'pointUpdated', 'createVisit']); // createVisit kept for compatibility but not used

const isOpen = computed({
    get: () => props.open,
    set: (value) => {
        emit('update:open', value);
        if (!value) {
            isCreateVisitMode.value = false;
            isEditVisitMode.value = false;
        }
    }
});

const localPoint = ref<MapPoint | null>(null);
const activeTab = ref('overview');
const mapNotes = ref('');
const isSaving = ref(false);
const history = ref<any[]>([]);
const stats = ref<any>(null);
const isLoadingData = ref(false);

const selectedVisit = ref<any>(null);

// Create Visit State
const isCreateVisitMode = ref(false);
const isEditVisitMode = ref(false);
const isFormMode = computed(() => isCreateVisitMode.value || isEditVisitMode.value);
const isDatePickerOpen = ref(false);
const isSavingVisit = ref(false);
const isDeletingVisit = ref(false);
const visitToDelete = ref<any>(null);
const showDeleteConfirm = ref(false);

const { onSubmit: onSubmitVisit, values: visitValues, errors: visitErrors, isSubmitting: isSubmittingVisit, resetForm: resetVisitForm, setFieldValue: setVisitFieldValue } = useVisitForm({}, {
    onSuccess: async (formValues) => {
        if (!localPoint.value) return;

        isSavingVisit.value = true;
        try {
            const payload = {
                visited_at: formValues.visited_at,
                visited_until: formValues.visited_until,
                protocol: formValues.protocol,
                external_participants: formValues.external_participants,
                participants: formValues.participants,
                industry_id: formValues.industry_id,
                box_given: formValues.box_given,
                box_types: formValues.box_types,
                visit_type: formValues.type,
            };

            const response = isEditVisitMode.value && selectedVisit.value
                ? await mapsApi.updateVisit(selectedVisit.value.id, payload)
                : await mapsApi.createVisit(localPoint.value.id, localPoint.value.type as 'customer' | 'lead', payload);

            if (response.status === 200) {
                toast.success(isEditVisitMode.value ? t('maps.messages.visit_updated') : t('maps.messages.visit_logged'));
                
                // Update local data
                loadFullPointDataAndHistory();
                
                // Update map point status
                const data = response.data;
                if (localPoint.value) {
                    localPoint.value.mapVisited = true;
                    localPoint.value.mapLastVisitedAt = data.map_last_visited_at || data.visited_at;
                    
                     emit('pointUpdated', {
                        id: localPoint.value.id,
                        type: localPoint.value.type,
                        mapVisited: true,
                        mapLastVisitedAt: data.map_last_visited_at || data.visited_at,
                        mapShape: data.map_shape,
                        // Ensure critical fields are passed back
                        lat: localPoint.value.lat,
                        lng: localPoint.value.lng,
                        countryId: localPoint.value.countryId,
                        city: localPoint.value.city
                    });
                }
                
                // Close create/edit mode and switch to history tab
                isCreateVisitMode.value = false;
                isEditVisitMode.value = false;
                activeTab.value = 'history';
                resetVisitForm();
            }
        } catch (error) {
            if (axios.isAxiosError(error)) {
                const message = error.response?.data?.message || t('maps.messages.visit_failed');
                toast.error(message);
            } else {
                toast.error(t('common.error_saving'));
            }
            console.error('Visit creation error:', error);
        } finally {
            isSavingVisit.value = false;
        }
    }
});

const handleDatePickerClick = (event: Event) => {
    const input = event.target as HTMLInputElement;
    if (isDatePickerOpen.value) {
        input.blur();
        isDatePickerOpen.value = false;
    } else {
        input.showPicker?.();
        isDatePickerOpen.value = true;
    }
};

const handleDatePickerBlur = () => {
    isDatePickerOpen.value = false;
};

const loadFullPointDataAndHistory = async () => {
    const currentPoint = localPoint.value;
    if (!currentPoint) return;

    isLoadingData.value = true;
    try {
        // Always fetch full details (the initial load only has marker-essential fields,
        // business data like revenueByYear, totalOrders, etc. requires a full fetch)
        const response = await mapsApi.getPointDetails(currentPoint.id, currentPoint.type as 'customer' | 'lead');
        const fullPoint = response.data;
        localPoint.value = fullPoint;
        mapNotes.value = fullPoint.mapNotes || '';

        const pointToUse = localPoint.value || currentPoint;

        // Then load history and stats
        const historyResponse = await mapsApi.getHistory(pointToUse.id, pointToUse.type as 'customer' | 'lead');
        const data = historyResponse.data;
        history.value = data.recentVisits || [];
        stats.value = data.stats || null;
    } catch (error) {
        console.error('Failed to load details:', error);
    } finally {
        isLoadingData.value = false;
    }
};

// Watch for point change to load details
watch(() => props.point, (newPoint) => {
    if (newPoint) {
        localPoint.value = { ...newPoint };
        mapNotes.value = newPoint.mapNotes || '';
        loadFullPointDataAndHistory();
        isCreateVisitMode.value = false; // Reset mode
        isEditVisitMode.value = false;
        selectedVisit.value = null;
        activeTab.value = 'overview';
    }
}, { immediate: true });

// Expose refresh method for parent components
defineExpose({
    refresh: loadFullPointDataAndHistory,
    openCreateVisitFromAi: (payload: any) => {
        // Wait a tick for the dialog component animations
        setTimeout(() => {
            const interactionMap: Record<string, string> = {
                'Phone': 'telephone',
                'Telephone': 'telephone',
                'Telefon': 'telephone',
                'Meeting': 'online_meeting',
                'Online': 'online_meeting',
                'On-Site': 'on_site_visit',
                'Vor Ort': 'on_site_visit',
            };
            const mappedType = (interactionMap[payload.interaction_type] || 'other') as "email" | "telephone" | "on_site_visit" | "online_meeting" | "other" | undefined;
        
            resetVisitForm({ 
                values: {
                    type: mappedType,
                    visited_at: formatDateTimeISO(),
                    visited_until: formatDateTimeISO(),
                    protocol: payload.summary || '',
                    external_participants: payload.attendees || '',
                    participants: [],
                    industry_id: localPoint.value?.industryId || null,
                    box_given: false,
                    box_types: [],
                }
            });
            isCreateVisitMode.value = true;
        }, 100);
    }
});

const saveMapFields = async () => {
    if (!props.point) return;

    isSaving.value = true;
    try {
        const response = await mapsApi.updateFields(
            props.point.id,
            props.point.type as 'customer' | 'lead',
            { map_notes: mapNotes.value }
        );

        if (response.status === 200) {
            toast.success(t('maps.notes.saved') || 'Map fields updated');
            if (localPoint.value) {
                localPoint.value.mapNotes = mapNotes.value;
            }
            emit('pointUpdated', { ...localPoint.value, mapNotes: mapNotes.value });
        } else {
            toast.error(t('maps.notes.failed_to_save') || 'Failed to update map fields');
        }
    } catch (error) {
        toast.error(t('common.error_saving') || 'An error occurred while saving');
        console.error(error);
    } finally {
        isSaving.value = false;
    }
};

const formatDate = (dateString: string | undefined) => {
    if (!dateString) return t('maps.status.never') || 'Never';
    return formatDateTime(dateString);
};

const openEditVisit = (visit: any) => {
    startEditVisit(visit);
};

const handleVisitUpdated = (updatedVisit: any) => {
    const index = history.value.findIndex(v => v.id === updatedVisit.id);
    if (index !== -1) {
        loadFullPointDataAndHistory();

        if (localPoint.value && updatedVisit.map_visited !== undefined) {
            localPoint.value.mapVisited = updatedVisit.map_visited;
            localPoint.value.mapLastVisitedAt = updatedVisit.map_last_visited_at;

            emit('pointUpdated', {
                id: props.point?.id,
                type: props.point?.type,
                mapVisited: updatedVisit.map_visited,
                mapLastVisitedAt: updatedVisit.map_last_visited_at,
                mapShape: updatedVisit.map_shape
            });
        }
    }
};

const startCreateVisit = () => {
    resetVisitForm({ 
        values: {
            type: 'on_site_visit',
            visited_at: formatDateTimeISO(),
            visited_until: formatDateTimeISO(),
            protocol: '',
            external_participants: '',
            participants: [],
            industry_id: localPoint.value?.industryId || null,
            box_given: false,
            box_types: [],
        }
    });
    isCreateVisitMode.value = true;
};

const startEditVisit = (visit: any) => {
    selectedVisit.value = visit;
    resetVisitForm({ 
        values: {
            type: visit.type || 'other',
            visited_at: visit.visited_at ? visit.visited_at.slice(0, 16) : '',
            visited_until: visit.visited_until ? visit.visited_until.slice(0, 16) : (visit.visited_at ? visit.visited_at.slice(0, 16) : ''),
            protocol: visit.protocol || '',
            external_participants: visit.external_participants || '',
            participants: visit.participants || [],
            industry_id: visit.industry_id || null,
            box_given: !!visit.box_given,
            box_types: visit.box_types || [],
        }
    });
    isEditVisitMode.value = true;
};

const handleDeleteVisit = async (visit: any) => {
    visitToDelete.value = visit;
    showDeleteConfirm.value = true;
};

const confirmDeleteVisit = async () => {
    if (!visitToDelete.value) return;

    isDeletingVisit.value = true;
    try {
        const response = await mapsApi.deleteVisit(visitToDelete.value.id);
        if (response.status === 200) {
            toast.success(t('common.deleted_successfully') || 'Visit deleted successfully');
            
            // Reload history and stats
            loadFullPointDataAndHistory();

            // Notify parent to refresh map marker data
            if (localPoint.value) {
                const data = response.data;
                localPoint.value.mapVisited = data.map_visited;
                localPoint.value.mapLastVisitedAt = data.map_last_visited_at;
                
                emit('pointUpdated', {
                    id: localPoint.value.id,
                    type: localPoint.value.type,
                    mapVisited: data.map_visited,
                    mapLastVisitedAt: data.map_last_visited_at,
                    mapShape: data.map_shape
                });
            }
        }
    } catch (error) {
        console.error('Failed to delete visit:', error);
        toast.error(t('common.error_deleting') || 'Failed to delete visit');
    } finally {
        isDeletingVisit.value = false;
        showDeleteConfirm.value = false;
        visitToDelete.value = null;
    }
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent
            class="sm:max-w-[780px] h-[85vh] bg-zinc-950/90 backdrop-blur-2xl border-white/10 shadow-[0_0_50px_-12px_rgba(0,0,0,0.5)] p-0 gap-0 overflow-hidden ring-1 ring-white/5 flex flex-col transition-all duration-500">
            <!-- Premium Header -->
            <div class="relative px-6 py-6 border-b border-white/5 overflow-hidden shrink-0 z-20 bg-zinc-950/50 backdrop-blur-md">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-transparent opacity-50" />
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-5">
                       <!-- Back Button in Create/Edit Mode -->
                        <div v-if="isFormMode" class="animate-in fade-in zoom-in slide-in-from-left-4 duration-300">
                             <Button variant="ghost" size="icon" @click="isCreateVisitMode = false; isEditVisitMode = false;" 
                                class="h-10 w-10 -ml-2 rounded-full hover:bg-white/5">
                                <ArrowLeft class="h-5 w-5" />
                             </Button>
                        </div>

                        <div class="relative group" v-else>
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-primary/50 to-primary/20 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500">
                            </div>
                            <div
                                class="relative p-4 rounded-2xl bg-zinc-900 border border-white/10 shadow-2xl flex items-center justify-center">
                                <Building2 v-if="point?.type === 'customer'" class="h-7 w-7 text-primary" />
                                <User v-else class="h-7 w-7 text-primary" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center gap-3 min-w-0">
                                <DialogTitle class="text-xl font-bold tracking-tight text-white/95 leading-tight min-w-0 truncate">
                                    <span v-if="isCreateVisitMode" class="animate-in fade-in slide-in-from-bottom-2">{{ t('maps.visit.log_new_interaction') }}</span>
                                    <span v-else-if="isEditVisitMode" class="animate-in fade-in slide-in-from-bottom-2">{{ t('maps.visit.edit_interaction') }}</span>
                                    <span v-else class="animate-in fade-in slide-in-from-top-2">{{ localPoint?.company || localPoint?.name || (isLoadingData ? t('common.loading') : t('maps.unknown')) }}</span>
                                </DialogTitle>
                                    <Badge v-if="!isFormMode" :variant="localPoint?.type === 'customer' ? 'default' : 'secondary'"
                                        class="shrink-0 rounded-full px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider shadow-lg shadow-black/20 ring-1 ring-white/10 animate-in fade-in zoom-in duration-500">
                                        {{ localPoint?.type === 'customer' ? t('maps.types.customer') : t('maps.types.lead')
                                        }}
                                    </Badge>
                            </div>

                            <!-- Assigned User Display -->
                            <div v-if="localPoint?.assignedUser && !isFormMode" class="flex items-center gap-2 animate-in fade-in slide-in-from-left-2 delay-200">
                                <User class="h-3 w-3 text-zinc-500" />
                                <span class="text-[10px] items-center uppercase tracking-widest text-zinc-500 font-bold">
                                    Betreuer: <span class="text-zinc-300">{{ localPoint.assignedUser }}</span>
                                </span>
                            </div>
                           
                             <DialogDescription v-if="isFormMode" class="text-xs text-zinc-400 font-medium leading-relaxed animate-in fade-in slide-in-from-bottom-1 delay-100">
                                {{ isEditVisitMode ? t('maps.visit.update_activity_details') : t('maps.visit.document_activity_with') }} <span v-if="!isEditVisitMode" class="text-white font-bold">{{ localPoint?.company || localPoint?.name }}</span>
                            </DialogDescription>
                             <DialogDescription v-else class="flex items-center gap-2 text-zinc-400 animate-in fade-in slide-in-from-top-1 delay-100">
                                <MapPin class="h-3.5 w-3.5 text-zinc-500" />
                                <span class="text-xs font-medium">{{ localPoint?.city ||
                                    t('maps.address.location_unknown') }}{{
                                        localPoint?.countryName ? `, ${localPoint.countryName}` : '' }}</span>
                                <span v-if="localPoint?.industry"
                                    class="inline-flex items-center before:content-['•'] before:mr-2 before:text-zinc-700 text-xs text-zinc-500">
                                    {{ localPoint.industry }}
                                </span>
                            </DialogDescription>

                        </div>
                    </div>

                    <!-- Visit Status Indicator -->
                    <div class="flex flex-col items-end pr-2" v-if="localPoint?.mapVisited && !isFormMode">
                        <div
                            class="flex items-center gap-3 px-3.5 py-2 rounded-2xl bg-zinc-900/80 border border-primary/20 shadow-[0_0_30px_-10px_rgba(var(--primary),0.2)] ring-1 ring-white/5 backdrop-blur-xl animate-in fade-in slide-in-from-right-8 duration-700">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-primary/10 text-primary ring-1 ring-primary/20 shadow-inner">
                                <CheckCircle2 class="h-4.5 w-4.5" />
                            </div>
                            <div class="flex flex-col">
                                <span
                                    class="text-[9px] font-black uppercase tracking-[0.2em] text-primary/80 leading-none mb-0.5">{{
                                        t('maps.status.last_visit') }}</span>
                                <span class="text-[13px] font-bold text-white tabular-nums tracking-tight leading-none">
                                    {{ localPoint?.mapLastVisitedAt ? formatDate(localPoint.mapLastVisitedAt) :
                                        t('maps.status.verified') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area - Sliding Container -->
            <ScrollArea class="flex-1 min-h-0 bg-black/20 pb-0">
                <div class="relative overflow-hidden">
                
                <!-- Normal Detail View -->
                <div class="w-full flex flex-col transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]"
                     :class="isFormMode ? 'absolute top-0 left-0 -translate-x-[20%] opacity-0 pointer-events-none' : 'relative translate-x-0 opacity-100'">
                    <Tabs v-model="activeTab" class="flex-1 flex flex-col min-h-0">
                        <div class="px-6 pt-5 pb-1 shrink-0">
                            <TabsList class="flex w-full bg-white/5 p-1 rounded-2xl border border-white/5">
                                <TabsTrigger value="overview"
                                    class="flex-1 rounded-xl text-xs font-bold uppercase tracking-widest data-[state=active]:bg-white data-[state=active]:text-black transition-all duration-300 py-2.5">
                                    <ClipboardList class="h-3.5 w-3.5 mr-2" />
                                    {{ t('maps.tabs.overview') }}
                                </TabsTrigger>
                                <TabsTrigger value="history"
                                    class="flex-1 rounded-xl text-xs font-bold uppercase tracking-widest data-[state=active]:bg-white data-[state=active]:text-black transition-all duration-300 py-2.5">
                                    <History class="h-3.5 w-3.5 mr-2" />
                                    {{ t('maps.tabs.history') }}
                                </TabsTrigger>
                                <TabsTrigger value="business" :disabled="point?.type !== 'customer'"
                                    class="flex-1 rounded-xl text-xs font-bold uppercase tracking-widest data-[state=active]:bg-white data-[state=active]:text-black transition-all duration-300 py-2.5 disabled:opacity-20 disabled:grayscale">
                                    <Landmark class="h-3.5 w-3.5 mr-2" />
                                    {{ t('maps.tabs.business') }}
                                </TabsTrigger>
                            </TabsList>
                        </div>

                        <div class="flex-1 px-6 py-5">
                            <TabsContent value="overview"
                                class="focus-visible:outline-none animate-in fade-in slide-in-from-bottom-4 duration-500 fill-mode-both outline-none mt-0">
                                <PointOverviewTab :point="localPoint" :is-loading="isLoadingData" :is-saving="isSaving"
                                    v-model:notes="mapNotes" @save="saveMapFields" />
                            </TabsContent>

                            <TabsContent value="history"
                                class="focus-visible:outline-none animate-in fade-in slide-in-from-bottom-4 duration-500 fill-mode-both outline-none mt-0">
                                <PointHistoryTab :history="history" :stats="stats" :is-loading="isLoadingData"
                                    :point-type="localPoint?.type" @editVisit="openEditVisit" @deleteVisit="handleDeleteVisit" />
                            </TabsContent>

                            <TabsContent value="business"
                                class="focus-visible:outline-none animate-in fade-in slide-in-from-bottom-4 duration-500 fill-mode-both outline-none mt-0">
                                <PointBusinessTab :point="localPoint" />
                            </TabsContent>
                        </div>
                    </Tabs>
                </div>

                <!-- Create/Edit Visit Form - Sliding In -->
                <div class="w-full flex flex-col bg-zinc-950/50 backdrop-blur-sm transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]"
                     :class="isFormMode ? 'relative translate-x-0 opacity-100' : 'absolute top-0 left-0 w-full translate-x-[100%] opacity-0 pointer-events-none'">
                        <VisitForm 
                            v-model="visitValues"
                            :errors="visitErrors"
                            :industries="industries"
                            :users="users"
                            :set-field-value="setVisitFieldValue"
                            :visit="selectedVisit"
                            @submit="onSubmitVisit"
                        />
                </div>

            </div>
            </ScrollArea>
            
            <!-- Footer Action Bar -->
            <div
                class="px-6 py-4.5 border-t border-white/5 bg-black/40 flex items-center justify-between shadow-[0_-10px_30px_rgba(0,0,0,0.5)] z-20 shrink-0">
                <Button variant="ghost" :disabled="isSavingVisit"
                    class="h-10 px-6 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 hover:text-white hover:bg-white/5 transition-all"
                    @click="isFormMode ? (isCreateVisitMode = false, isEditVisitMode = false) : emit('update:open', false)">
                    {{ isFormMode ? t('maps.visit.cancel') : t('maps.actions.close_sheet') }}
                </Button>
                
                <div class="flex items-center gap-4">
                    <!-- Navigation Buttons -->
                    <div v-if="!isFormMode && localPoint" class="flex items-center">
                        <Button 
                            variant="secondary"
                            class="h-10 px-4 mr-2 gap-2 bg-white/5 border border-white/10 hover:bg-white/10 text-zinc-300 text-[10px] font-black uppercase tracking-[0.2em]"
                            @click="$inertia.visit(`/${localPoint.type === 'customer' ? 'customers' : 'leads'}/${localPoint.id}`)"
                        >
                            <Box class="h-3.5 w-3.5" />
                            {{ localPoint.type === 'customer' ? 'Zum Kunde' : 'Zum Lead' }}
                        </Button>
                    </div>

                    <Button v-if="!isFormMode" @click="startCreateVisit" :disabled="isLoadingData"
                        class="h-11 px-8 rounded-2xl bg-white text-black hover:bg-zinc-200 shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 scale-100 hover:scale-105 active:scale-95 group">
                        <Plus class="h-4 w-4 mr-2 group-hover:rotate-90 transition-transform duration-500" />
                        <span class="text-xs font-bold uppercase tracking-widest">{{ t('maps.actions.post_new_visit')
                            }}</span>
                    </Button>
                    
                     <Button v-else @click="onSubmitVisit" :disabled="isSavingVisit"
                        class="h-11 px-8 rounded-2xl bg-white text-black hover:bg-zinc-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 scale-100 hover:scale-105 active:scale-95 group">
                        <Loader2 v-if="isSavingVisit" class="h-4 w-4 mr-2 animate-spin" />
                        <BookmarkCheck v-else class="h-4 w-4 mr-2 group-hover:scale-110 transition-transform duration-500" />
                        <span class="text-xs font-bold uppercase tracking-widest">{{ isSavingVisit ? t('maps.visit.syncing') : (isEditVisitMode ? t('maps.visit.save_changes') : t('maps.visit.sync_activity')) }}</span>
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
                <AlertDialogAction @click="confirmDeleteVisit" :disabled="isDeletingVisit" class="rounded-xl bg-red-600 text-white hover:bg-red-700 shadow-lg shadow-red-900/20 transition-all duration-300 gap-2 border-none">
                    <Loader2 v-if="isDeletingVisit" class="h-4 w-4 animate-spin" />
                    <Trash2 v-else class="h-4 w-4" />
                    {{ t('common.delete') || 'Löschen' }}
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
