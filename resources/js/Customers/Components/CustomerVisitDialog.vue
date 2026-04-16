<script setup lang="ts">
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Dialog, DialogContent, DialogTitle, DialogDescription } from '@/shared/components/ui/dialog';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import { Button } from '@/shared/components/ui/button';
import { Loader2, BookmarkCheck, ArrowLeft, Building2, MapPin } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import mapsApi from '@/Maps/api/mapsApi';
import { useVisitForm } from '@/Maps/Composables/useVisitForm';
import VisitForm from '@/Maps/Components/PointDetails/VisitForm.vue';
import type { Customer, Industry } from '@/Customers/Types';
import axios from 'axios';

const { t } = useI18n();

const props = defineProps<{
    open: boolean;
    customer: Customer | null;
    industries?: Industry[];
    users?: { id: number; name: string }[];
}>();

const emit = defineEmits(['update:open', 'success']);

const isOpen = computed({
    get: () => props.open,
    set: (value) => emit('update:open', value),
});

const isSavingVisit = ref(false);

const { onSubmit: onSubmitVisit, values: visitValues, errors: visitErrors, resetForm: resetVisitForm, setFieldValue: setVisitFieldValue } = useVisitForm({}, {
    onSuccess: async (formValues) => {
        if (!props.customer) return;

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

            const response = await mapsApi.createVisit(props.customer.id, 'customer', payload);

            if (response.status === 200) {
                toast.success(t('maps.messages.visit_logged'));
                emit('success');
                isOpen.value = false;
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

// Initialize form when dialog opens
const initForm = () => {
    resetVisitForm({
        values: {
            type: 'on_site_visit',
            visited_at: new Date().toISOString().slice(0, 16),
            visited_until: new Date().toISOString().slice(0, 16),
            protocol: '',
            external_participants: '',
            participants: [],
            industry_id: props.customer?.industry_id || null, // Use customer's industry if available
            box_given: false,
            box_types: [],
        }
    });
};

// Start form when dialog opens
// We can use a watcher on isOpen, or just rely on the fact that when it opens we'll want a fresh form
import { watch } from 'vue';
watch(isOpen, (newVal) => {
    if (newVal && props.customer) {
        initForm();
    }
});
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
                        <div class="relative group">
                            <div class="absolute -inset-1 bg-gradient-to-r from-primary/50 to-primary/20 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500"></div>
                            <div class="relative p-4 rounded-2xl bg-zinc-900 border border-white/10 shadow-2xl flex items-center justify-center">
                                <Building2 class="h-7 w-7 text-primary" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center gap-3 min-w-0">
                                <DialogTitle class="text-xl font-bold tracking-tight text-white/95 leading-tight min-w-0 truncate">
                                    <span class="animate-in fade-in slide-in-from-bottom-2">{{ t('maps.visit.log_new_interaction') }}</span>
                                </DialogTitle>
                            </div>
                            
                            <DialogDescription class="flex items-center gap-2 text-zinc-400 animate-in fade-in slide-in-from-top-1 delay-100">
                                {{ t('maps.visit.document_activity_with') }} <span class="text-white font-bold">{{ customer?.name || customer?.company }}</span>
                            </DialogDescription>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area - Scrollable -->
            <div class="flex-1 min-h-0 relative bg-black/20">
                <ScrollArea class="h-full w-full">
                    <VisitForm 
                        v-model="visitValues"
                        :errors="visitErrors"
                        :industries="industries"
                        :users="users"
                        :set-field-value="setVisitFieldValue"
                        @submit="onSubmitVisit"
                    />
                </ScrollArea>
            </div>

            <!-- Footer Action Bar -->
            <div class="px-6 py-4.5 border-t border-white/5 bg-black/40 flex items-center justify-between shadow-[0_-10px_30px_rgba(0,0,0,0.5)] z-20 shrink-0">
                <Button variant="ghost" :disabled="isSavingVisit"
                    class="h-10 px-6 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 hover:text-white hover:bg-white/5 transition-all"
                    @click="isOpen = false">
                    {{ t('maps.visit.cancel') }}
                </Button>
                
                <div class="flex items-center gap-4">
                     <Button @click="onSubmitVisit" :disabled="isSavingVisit"
                        class="h-11 px-8 rounded-2xl bg-white text-black hover:bg-zinc-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 scale-100 hover:scale-105 active:scale-95 group">
                        <Loader2 v-if="isSavingVisit" class="h-4 w-4 mr-2 animate-spin" />
                        <BookmarkCheck v-else class="h-4 w-4 mr-2 group-hover:scale-110 transition-transform duration-500" />
                        <span class="text-xs font-bold uppercase tracking-widest">{{ isSavingVisit ? t('maps.visit.syncing') : t('maps.visit.sync_activity') }}</span>
                    </Button>
                </div>
            </div>

        </DialogContent>
    </Dialog>
</template>
