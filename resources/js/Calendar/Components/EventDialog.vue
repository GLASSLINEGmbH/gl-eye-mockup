<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { usePage, router } from '@inertiajs/vue3';
import { formatISO, addHours } from 'date-fns';
import {
    Dialog, DialogContent, DialogTitle, DialogDescription,
} from '@/shared/components/ui/dialog';
import {
    AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent,
    AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle,
} from '@/shared/components/ui/alert-dialog';
import { Button } from '@/shared/components/ui/button';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Badge } from '@/shared/components/ui/badge';
import { Input } from '@/shared/components/ui/input';
import { Textarea } from '@/shared/components/ui/textarea';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Switch } from '@/shared/components/ui/switch';
import { Checkbox } from '@/shared/components/ui/checkbox';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/shared/components/ui/popover';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/shared/components/ui/command';
import {
    Calendar, User, Users, FileText, MapPin, Edit, Loader2, Trash2,
    Clock, Repeat, CalendarDays, Handshake, Briefcase, Phone, ArrowLeft,
    CheckCircle2, XCircle, HelpCircle, Plus, Save, Check, ChevronsUpDown, X
} from 'lucide-vue-next';
import { formatDateTime } from '@/shared/lib/formatters';
import { formatDateTimeISO } from '@/shared/lib/dateUtils';
import { toast } from 'vue-sonner';
import { cn } from '@/shared/lib/utils';
import { store, update, destroy } from '@/actions/Src/Presentation/CalendarManagement/Controllers/CalendarEventController';
import { useEventForm, type EventFormData } from '@/Calendar/Composables/useEventForm';
import type { CalendarEvent, EventType, EventStatus, RecurrencePattern } from '@/Calendar/Types/CalendarEvent';

const { t } = useI18n();

interface User {
    id: number;
    name: string;
}

const props = withDefaults(defineProps<{
    event: CalendarEvent | null;
    open: boolean;
    eventTypes: EventType[];
    eventStatuses: EventStatus[];
    recurrencePatterns: RecurrencePattern[];
    users?: User[];
    initialDate?: Date | null;
    mode?: 'view' | 'edit' | 'create';
}>(), {
    users: () => [],
    initialDate: null,
    mode: 'view',
});

const emit = defineEmits(['update:open', 'saved', 'deleted']);

const isOpen = computed({
    get: () => props.open,
    set: (value) => {
        emit('update:open', value);
        if (!value) {
            isEditMode.value = false;
        }
    }
});

// Mode tracking
const isEditMode = ref(props.mode === 'edit');
const isCreateMode = computed(() => props.mode === 'create' && !props.event?.id);
const isFormMode = computed(() => isEditMode.value || isCreateMode.value);

// Track when to reset form
watch(() => props.mode, (newMode) => {
    isEditMode.value = newMode === 'edit';
});

const page = usePage();
const isAdmin = computed(() => {
    const userRoles = (page.props.auth as any)?.user?.roles || [];
    return userRoles.some((role: string) => role === 'Admin' || role === 'Super Admin');
});

const isDeleting = ref(false);
const showDeleteConfirm = ref(false);

// === Form Logic ===
const getInitialValues = (): EventFormData => {
    if (props.event) {
        const userIds = props.event.participants?.filter(p => p.type === 'User').map(p => p.participant_id) || [];
        return {
            title: props.event.title,
            description: props.event.description || '',
            location: props.event.location || '',
            starts_at: props.event.starts_at ? formatDateTimeISO(new Date(props.event.starts_at)) : '',
            ends_at: props.event.ends_at ? formatDateTimeISO(new Date(props.event.ends_at)) : '',
            all_day: props.event.all_day || false,
            event_type: (props.event.event_type?.value || 'meeting') as EventFormData['event_type'],
            custom_type_label: props.event.custom_type_label || '',
            color: props.event.color || null,
            status: (props.event.status?.value || 'pending') as EventFormData['status'],
            recurrence_pattern: (props.event.recurrence_pattern?.value || 'none') as EventFormData['recurrence_pattern'],
            recurrence_end_date: props.event.recurrence_end_date || '',
            participants: { users: userIds, customers: [], leads: [] },
        };
    }
    
    const startDate = props.initialDate ? formatISO(props.initialDate).slice(0, 16) : formatDateTimeISO();
    const endDate = props.initialDate ? formatISO(addHours(props.initialDate, 1)).slice(0, 16) : formatDateTimeISO();
    
    return {
        title: '',
        description: '',
        location: '',
        starts_at: startDate,
        ends_at: endDate,
        all_day: false,
        event_type: 'meeting',
        custom_type_label: '',
        color: null,
        status: 'pending',
        recurrence_pattern: 'none',
        recurrence_end_date: '',
        participants: { users: [], customers: [], leads: [] },
    };
};

const { onSubmit, resetForm, setFieldValue, values, errors, isSubmitting, defineField } = useEventForm(
    getInitialValues(),
    {
        onSuccess: async (formData) => {
            try {
                const action = props.event?.id 
                    ? update(props.event.id)
                    : store();

                // Extract participants and dates
                const { participants, starts_at, ends_at, ...eventData } = formData;

                router.visit(action.url, {
                    method: action.method as 'post' | 'put',
                    data: {
                        ...eventData,
                        starts_at: starts_at ? new Date(starts_at).toISOString() : '',
                        ends_at: ends_at ? new Date(ends_at).toISOString() : '',
                        user_ids: participants?.users ?? [],
                        customer_ids: participants?.customers ?? [],
                        lead_ids: participants?.leads ?? [],
                    },
                    preserveState: true,
                    preserveScroll: true,
                    onSuccess: () => {
                        // Let backend handle the success notification
                        emit('update:open', false);
                        isEditMode.value = false;
                        resetForm();
                    },
                    onError: (errors) => {
                        Object.entries(errors).forEach(([, value]) => {
                            toast.error(value as string);
                        });
                    },
                });
            } catch {
                toast.error(t('common.error'));
            }
        },
    }
);

const [title] = defineField('title');
const [description] = defineField('description');
const [location] = defineField('location');
const [startsAt] = defineField('starts_at');
const [endsAt] = defineField('ends_at');
const [allDay] = defineField('all_day');
const [eventType] = defineField('event_type');
const [status] = defineField('status');
const [recurrencePattern] = defineField('recurrence_pattern');
const [recurrenceEndDate] = defineField('recurrence_end_date');

// Watch for event changes to sync form
watch(() => props.event, (newEvent) => {
    if (newEvent) {
        const initialValues = getInitialValues();
        resetForm({ values: initialValues });
    }
}, { immediate: true });

// Watch for dialog open to reset form in create mode
watch(() => props.open, (isOpenVal) => {
    if (isOpenVal && isCreateMode.value) {
        resetForm({ values: getInitialValues() });
    }
});

// === User Selection ===
const openUserPopover = ref(false);
const toggleUserSelection = (userId: number) => {
    const currentUsers = values.participants?.users ?? [];
    const newUsers = currentUsers.includes(userId)
        ? currentUsers.filter(id => id !== userId)
        : [...currentUsers, userId];
    setFieldValue('participants', {
        users: newUsers,
        customers: values.participants?.customers ?? [],
        leads: values.participants?.leads ?? []
    });
};

// === Icon Mappings ===
const eventTypeIcon = computed(() => {
    switch (props.event?.event_type?.value) {
        case 'meeting': return Briefcase;
        case 'call': return Phone;
        case 'visit': return Handshake;
        default: return Calendar;
    }
});

const statusIcon = computed(() => {
    switch (props.event?.status?.value) {
        case 'confirmed': return CheckCircle2;
        case 'cancelled': return XCircle;
        case 'pending': return HelpCircle;
        default: return Calendar;
    }
});

// === Actions ===
const startEdit = () => {
    isEditMode.value = true;
};

const cancelEdit = () => {
    isEditMode.value = false;
    resetForm({ values: getInitialValues() });
};

const handleDelete = () => {
    if (!props.event || isDeleting.value) return;

    router.delete(destroy.url(props.event.id), {
        onBefore: () => {
            isDeleting.value = true;
        },
        onSuccess: () => {
            emit('deleted', props.event?.id);
            isOpen.value = false;
            showDeleteConfirm.value = false;
        },
        onError: (errors) => {
            console.error('Failed to delete event:', errors);
            toast.error(t('common.error_deleting') || 'Failed to delete event');
        },
        onFinish: () => {
            isDeleting.value = false;
        },
        preserveScroll: true,
        preserveState: true,
    });
};

const formatTimeRange = computed(() => {
    if (!props.event) return '';
    if (props.event.all_day) return t('calendar.all_day');
    
    const start = formatDateTime(props.event.starts_at);
    const end = props.event.ends_at ? formatDateTime(props.event.ends_at).split(',')[1]?.trim() : '';
    return end ? `${start} - ${end}` : start;
});

// Filter out 'visit' from event types for manual creation
const filteredEventTypes = computed(() => 
    props.eventTypes.filter(et => et.value !== 'visit')
);
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent
            class="sm:max-w-[780px] h-[85vh] bg-zinc-950/90 backdrop-blur-2xl border-white/10 shadow-[0_0_50px_-12px_rgba(0,0,0,0.5)] p-0 gap-0 overflow-hidden ring-1 ring-white/5 flex flex-col transition-all duration-500">
            
            <!-- Header -->
            <div class="relative px-6 py-6 border-b border-white/5 overflow-hidden shrink-0 z-20 bg-zinc-950/50 backdrop-blur-md">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-transparent opacity-50" />
                
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-5">
                        <!-- Back Button in Edit Mode -->
                        <div v-if="isEditMode && !isCreateMode" class="animate-in fade-in zoom-in slide-in-from-left-4 duration-300">
                             <Button variant="ghost" size="icon" @click="cancelEdit" 
                                class="h-10 w-10 -ml-2 rounded-full hover:bg-white/5">
                                <ArrowLeft class="h-5 w-5" />
                             </Button>
                        </div>

                        <div class="relative group" v-else>
                            <div class="absolute -inset-1 bg-gradient-to-r from-primary/50 to-primary/20 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                            <div class="relative p-4 rounded-2xl bg-zinc-900 border border-white/10 shadow-2xl flex items-center justify-center">
                                <component :is="isCreateMode ? Plus : eventTypeIcon" class="h-7 w-7 text-primary" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center gap-3">
                                <DialogTitle class="text-xl font-bold tracking-tight text-white/95">
                                    <span v-if="isCreateMode" class="animate-in fade-in slide-in-from-bottom-2">{{ t('calendar.create_event') }}</span>
                                    <span v-else-if="isEditMode" class="animate-in fade-in slide-in-from-bottom-2">{{ t('common.edit') }}: {{ event?.title }}</span>
                                    <span v-else>{{ event?.title || t('calendar.event_details') }}</span>
                                </DialogTitle>
                                <Badge v-if="event?.event_type && !isFormMode" 
                                    :style="{ backgroundColor: event.event_type.color + '20', color: event.event_type.color }"
                                    class="rounded-full px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider shadow-lg shadow-black/20 ring-1 ring-white/10">
                                    {{ event.event_type.label }}
                                </Badge>
                            </div>
                            
                            <DialogDescription class="flex items-center gap-2 text-zinc-400">
                                <Calendar class="h-3.5 w-3.5 text-zinc-500" />
                                <span v-if="isFormMode" class="text-xs font-medium">{{ isCreateMode ? t('calendar.fill_event_details') : t('calendar.edit_event_details') }}</span>
                                <span v-else class="text-xs font-medium">{{ formatTimeRange }}</span>
                            </DialogDescription>
                        </div>
                    </div>

                    <div class="flex items-center gap-2" v-if="!isFormMode">
                        <Button 
                            v-if="event?.can_delete || isAdmin"
                            variant="destructive" 
                            size="sm"
                            class="h-9 w-9 p-0 rounded-xl border-white/5 bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white hover:shadow-[0_0_20px_rgba(239,68,68,0.3)] transition-all duration-300"
                            @click="showDeleteConfirm = true"
                        >
                            <Trash2 class="h-4 w-4" />
                        </Button>
                        <Button variant="ghost" size="icon" @click="isOpen = false" 
                            class="h-9 w-9 p-0 rounded-xl text-zinc-400 hover:text-white hover:bg-white/10 transition-colors">
                            <X class="h-5 w-5" />
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Content Area - Sliding Container -->
            <ScrollArea class="flex-1 min-h-0 bg-black/20 pb-0">
                <div class="relative overflow-hidden">

                    <!-- View Mode Panel -->
                    <div class="w-full flex flex-col transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]"
                         :class="isFormMode ? 'absolute inset-x-0 top-0 -translate-x-[20%] opacity-0 pointer-events-none invisible' : 'relative translate-x-0 opacity-100 visible'">
                        <div v-if="event" class="p-6 space-y-6">
                            <!-- Status & Type Card -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">
                                    {{ t('calendar.fields.status') }} & {{ t('calendar.fields.event_type') }}
                                </h3>
                                
                                <div class="flex items-center gap-4">
                                    <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 flex-1">
                                        <component :is="statusIcon" class="h-5 w-5 text-primary" />
                                        <div>
                                            <div class="text-xs text-zinc-500 uppercase tracking-wider">{{ t('calendar.fields.status') }}</div>
                                            <div class="text-sm font-medium text-white">{{ event.status?.label }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 flex-1">
                                        <component :is="eventTypeIcon" class="h-5 w-5" :style="{ color: event.event_type?.color }" />
                                        <div>
                                            <div class="text-xs text-zinc-500 uppercase tracking-wider">{{ t('calendar.fields.event_type') }}</div>
                                            <div class="text-sm font-medium text-white">{{ event.event_type?.label }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Date & Time Card -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <CalendarDays class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.date_time') || 'Date & Time' }}</h3>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="p-3 rounded-xl bg-white/5">
                                        <div class="text-xs text-zinc-500 uppercase tracking-wider mb-1">{{ t('calendar.fields.starts_at') }}</div>
                                        <div class="text-sm font-medium text-white">{{ formatDateTime(event.starts_at) }}</div>
                                    </div>
                                    <div class="p-3 rounded-xl bg-white/5">
                                        <div class="text-xs text-zinc-500 uppercase tracking-wider mb-1">{{ t('calendar.fields.ends_at') }}</div>
                                        <div class="text-sm font-medium text-white">{{ event.ends_at ? formatDateTime(event.ends_at) : '-' }}</div>
                                    </div>
                                </div>

                                <div v-if="event.all_day" class="flex items-center gap-2 text-sm text-primary">
                                    <Clock class="h-4 w-4" />
                                    {{ t('calendar.fields.all_day') }}
                                </div>
                            </div>

                            <!-- Location Card -->
                            <div v-if="event.location" class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <div class="flex items-center gap-2">
                                    <MapPin class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.location') }}</h3>
                                </div>
                                <p class="text-sm text-zinc-300">{{ event.location }}</p>
                            </div>

                            <!-- Description Card -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.description') }}</h3>
                                </div>
                                <p v-if="event.description" class="text-sm text-zinc-300 leading-relaxed whitespace-pre-wrap">{{ event.description }}</p>
                                <p v-else class="text-sm text-zinc-500 italic">{{ t('calendar.no_description') || 'No description' }}</p>
                            </div>

                            <!-- Participants Card -->
                            <div v-if="event.participants && event.participants.length > 0" class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <div class="flex items-center gap-2">
                                    <Users class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.participants') }}</h3>
                                </div>
                                <div class="space-y-2">
                                    <div v-for="participant in event.participants" :key="participant.id"
                                        class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                                        <div class="flex items-center gap-3">
                                            <User class="h-4 w-4 text-primary shrink-0" />
                                            <span class="text-sm text-white">{{ participant.display_name }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <Badge variant="outline" class="text-[10px] rounded-full">
                                                {{ participant.role?.label }}
                                            </Badge>
                                            <Badge 
                                                :variant="participant.status?.value === 'accepted' ? 'default' : 'secondary'"
                                                class="text-[10px] rounded-full">
                                                {{ participant.status?.label }}
                                            </Badge>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recurrence Card -->
                            <div v-if="event.is_recurring" class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <div class="flex items-center gap-2">
                                    <Repeat class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.recurrence') }}</h3>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="p-3 rounded-xl bg-white/5 flex-1">
                                        <div class="text-xs text-zinc-500 uppercase tracking-wider mb-1">{{ t('calendar.fields.pattern') || 'Pattern' }}</div>
                                        <div class="text-sm font-medium text-white">{{ event.recurrence_pattern?.label }}</div>
                                    </div>
                                    <div v-if="event.recurrence_end_date" class="p-3 rounded-xl bg-white/5 flex-1">
                                        <div class="text-xs text-zinc-500 uppercase tracking-wider mb-1">{{ t('calendar.fields.recurrence_end') || 'Ends' }}</div>
                                        <div class="text-sm font-medium text-white">{{ event.recurrence_end_date }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Metadata -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-3">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.details') || 'Details' }}</h3>
                                <div class="grid grid-cols-2 gap-3 text-sm">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-zinc-500 text-xs uppercase tracking-wider">{{ t('calendar.created_by') || 'Created by' }}</span>
                                        <span class="text-white font-medium">{{ event.creator?.name || '-' }}</span>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-zinc-500 text-xs uppercase tracking-wider">{{ t('calendar.created_at') || 'Created' }}</span>
                                        <span class="text-white font-medium">{{ event.created_at ? formatDateTime(event.created_at) : '-' }}</span>
                                    </div>
                                    <div v-if="event.is_from_visit" class="col-span-2 flex items-center gap-2 p-2 rounded-lg bg-primary/10 text-primary text-xs">
                                        <Handshake class="h-4 w-4" />
                                        {{ t('calendar.from_visit') || 'Created from a visit' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit/Create Form Panel - Sliding In -->
                    <div class="w-full flex flex-col bg-zinc-950/50 backdrop-blur-sm transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]"
                         :class="isFormMode ? 'relative translate-x-0 opacity-100 visible' : 'absolute inset-x-0 top-0 translate-x-[100%] opacity-0 pointer-events-none invisible'">
                        <form @submit.prevent="onSubmit" class="p-6 space-y-6">
                            <!-- Title & Event Type -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.basic_info') || 'Basic Info' }}</h3>
                                
                                <div class="space-y-4">
                                    <div class="space-y-2">
                                        <Label for="title" class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.title') }} *</Label>
                                        <Input
                                            id="title"
                                            v-model="title"
                                            :placeholder="t('calendar.placeholders.title')"
                                            class="bg-white/5 border-white/10 focus:border-primary"
                                        />
                                        <p v-if="errors.title" class="text-xs text-red-500">{{ errors.title }}</p>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="space-y-2">
                                            <Label class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.event_type') }}</Label>
                                            <Select v-model="eventType">
                                                <SelectTrigger class="bg-white/5 border-white/10">
                                                    <SelectValue :placeholder="t('calendar.select_type')" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem v-for="type in filteredEventTypes" :key="type.value" :value="type.value">
                                                        {{ type.label }}
                                                    </SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </div>

                                        <div class="space-y-2">
                                            <Label class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.status') }}</Label>
                                            <Select v-model="status">
                                                <SelectTrigger class="bg-white/5 border-white/10">
                                                    <SelectValue :placeholder="t('calendar.select_status')" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem v-for="status in eventStatuses" :key="status.value" :value="status.value">
                                                        {{ status.label }}
                                                    </SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Date & Time -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <CalendarDays class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.date_time') || 'Date & Time' }}</h3>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <Label class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.starts_at') }} *</Label>
                                        <Input
                                            type="datetime-local"
                                            v-model="startsAt"
                                            class="bg-white/5 border-white/10 focus:border-primary"
                                        />
                                    </div>
                                    <div class="space-y-2">
                                        <Label class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.ends_at') }}</Label>
                                        <Input
                                            type="datetime-local"
                                            v-model="endsAt"
                                            class="bg-white/5 border-white/10 focus:border-primary"
                                        />
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <Checkbox
                                        id="all_day"
                                        :checked="allDay"
                                        @update:checked="(val: boolean) => setFieldValue('all_day', val)"
                                    />
                                    <Label for="all_day" class="text-sm text-zinc-300 cursor-pointer">{{ t('calendar.fields.all_day') }}</Label>
                                </div>
                            </div>

                            <!-- Participants -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <Users class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.participants') }}</h3>
                                </div>

                                <Popover v-model:open="openUserPopover">
                                    <PopoverTrigger as-child>
                                        <Button variant="outline" role="combobox" class="w-full justify-between bg-white/5 border-white/10 hover:bg-white/10">
                                            <span v-if="values.participants?.users?.length">
                                                {{ values.participants?.users?.length }} {{ t('calendar.users_selected') || 'users selected' }}
                                            </span>
                                            <span v-else class="text-zinc-500">{{ t('calendar.select_users') || 'Select users...' }}</span>
                                            <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                        </Button>
                                    </PopoverTrigger>
                                    <PopoverContent class="w-[400px] p-0">
                                        <Command>
                                            <CommandInput :placeholder="t('calendar.search_users') || 'Search users...'" />
                                            <CommandList>
                                                <CommandEmpty>{{ t('calendar.no_users_found') || 'No users found.' }}</CommandEmpty>
                                                <CommandGroup>
                                                    <CommandItem
                                                        v-for="user in users"
                                                        :key="user.id"
                                                        :value="user.name"
                                                        @select="toggleUserSelection(user.id)"
                                                        class="cursor-pointer"
                                                    >
                                                        <div class="flex items-center gap-2">
                                                            <Check
                                                                :class="cn(
                                                                    'h-4 w-4',
                                                                    values.participants?.users?.includes(user.id) ? 'opacity-100' : 'opacity-0'
                                                                )"
                                                            />
                                                            <User class="h-4 w-4 text-primary" />
                                                            {{ user.name }}
                                                        </div>
                                                    </CommandItem>
                                                </CommandGroup>
                                            </CommandList>
                                        </Command>
                                    </PopoverContent>
                                </Popover>

                                <!-- Selected Users -->
                                <div v-if="values.participants?.users?.length" class="flex flex-wrap gap-2">
                                    <Badge v-for="userId in (values.participants?.users ?? [])" :key="userId" variant="secondary" class="gap-1">
                                        <User class="h-3 w-3" />
                                        {{ users?.find(u => u.id === userId)?.name }}
                                        <button type="button" @click="toggleUserSelection(userId)" class="ml-1 hover:text-red-400">
                                            <X class="h-3 w-3" />
                                        </button>
                                    </Badge>
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <MapPin class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.location') }}</h3>
                                </div>
                                <Input
                                    v-model="location"
                                    :placeholder="t('calendar.placeholders.location') || 'Enter location...'"
                                    class="bg-white/5 border-white/10 focus:border-primary"
                                />
                            </div>

                            <!-- Description -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <FileText class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.description') }}</h3>
                                </div>
                                <Textarea
                                    v-model="description"
                                    :placeholder="t('calendar.placeholders.description') || 'Add description...'"
                                    class="min-h-[100px] bg-white/5 border-white/10 focus:border-primary resize-none"
                                />
                            </div>

                            <!-- Recurrence -->
                            <div class="p-5 rounded-2xl bg-zinc-900/50 border border-white/5 space-y-4">
                                <div class="flex items-center gap-2">
                                    <Repeat class="h-4 w-4 text-zinc-500" />
                                    <h3 class="text-sm font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.recurrence') }}</h3>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <Label class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.pattern') || 'Pattern' }}</Label>
                                        <Select v-model="recurrencePattern">
                                            <SelectTrigger class="bg-white/5 border-white/10">
                                                <SelectValue :placeholder="t('calendar.select_pattern') || 'Select pattern'" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem v-for="pattern in recurrencePatterns" :key="pattern.value" :value="pattern.value">
                                                    {{ pattern.label }}
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                    
                                    <div v-if="recurrencePattern !== 'none'" class="space-y-2">
                                        <Label class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ t('calendar.fields.recurrence_end') || 'End Date' }}</Label>
                                        <Input
                                            type="date"
                                            v-model="recurrenceEndDate"
                                            class="bg-white/5 border-white/10 focus:border-primary"
                                        />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </ScrollArea>

            <!-- Footer -->
            <div class="px-6 py-4 border-t border-white/5 bg-black/40 flex items-center justify-between shadow-[0_-10px_30px_rgba(0,0,0,0.5)] z-20 shrink-0">
                <Button variant="ghost" :disabled="isSubmitting"
                    class="h-10 px-6 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 hover:text-white hover:bg-white/5"
                    @click="isFormMode ? cancelEdit() : (isOpen = false)">
                    {{ isFormMode ? t('common.cancel') : t('common.close') }}
                </Button>
                
                <div class="flex items-center gap-4">
                    <!-- View Mode Footer -->
                    <Button v-if="!isFormMode && event?.can_edit" variant="default" @click="startEdit"
                        class="h-11 px-8 rounded-2xl bg-white text-black hover:bg-zinc-200 shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 scale-100 hover:scale-105 active:scale-95 group">
                        <Edit class="h-4 w-4 mr-2 group-hover:rotate-12 transition-transform duration-500" />
                        <span class="text-xs font-bold uppercase tracking-widest">{{ t('common.edit') }}</span>
                    </Button>
                    
                    <!-- Form Mode Footer -->
                    <Button v-if="isFormMode" @click="onSubmit" :disabled="isSubmitting"
                        class="h-11 px-8 rounded-2xl bg-white text-black hover:bg-zinc-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 scale-100 hover:scale-105 active:scale-95 group">
                        <Loader2 v-if="isSubmitting" class="h-4 w-4 mr-2 animate-spin" />
                        <Save v-else class="h-4 w-4 mr-2 group-hover:scale-110 transition-transform duration-500" />
                        <span class="text-xs font-bold uppercase tracking-widest">{{ isSubmitting ? t('common.saving') : (isCreateMode ? t('calendar.create_event') : t('common.save')) }}</span>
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
                    {{ t('common.confirm_delete') || 'Are you sure?' }}
                </AlertDialogTitle>
                <AlertDialogDescription class="text-zinc-400 text-sm leading-relaxed mt-2">
                    {{ t('calendar.messages.delete_confirm') || 'This event will be permanently deleted.' }}
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter class="mt-6 gap-3">
                <AlertDialogCancel @click="showDeleteConfirm = false" class="rounded-xl border-white/5 bg-white/5 text-zinc-400 hover:bg-white/10 hover:text-white transition-all duration-300">
                    {{ t('common.cancel') || 'Cancel' }}
                </AlertDialogCancel>
                <AlertDialogAction @click="handleDelete" :disabled="isDeleting" class="rounded-xl bg-red-600 text-white hover:bg-red-700 shadow-lg shadow-red-900/20 transition-all duration-300 gap-2 border-none">
                    <Loader2 v-if="isDeleting" class="h-4 w-4 animate-spin" />
                    <Trash2 v-else class="h-4 w-4" />
                    {{ t('common.delete') || 'Delete' }}
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
