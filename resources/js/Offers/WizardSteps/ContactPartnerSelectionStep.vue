<script setup lang="ts">
import { ref, computed, nextTick, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Check, Pencil, Plus, UserPlus, X } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import { contactPartnerApi } from '@/shared/services/api';
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { Button } from '@/shared/components/ui/button';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/shared/components/ui/command';
import { ScrollArea } from '@/shared/components/ui/scroll-area';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/shared/components/ui/popover';
import { useInitials } from '@/shared/composables/useInitials';
import { useToast } from '@/shared/composables/useToast';
import CreateContactPartnerDialog from '@/ContactPartners/Components/CreateContactPartnerDialog.vue';
import EditContactPartnerDialog from '@/ContactPartners/Components/EditContactPartnerDialog.vue';
import type { ContactPartner } from '../Types';

interface Props {
    partners: ContactPartner[];
    modelValue: (number | null)[]; // Expected length 3
}

const props = defineProps<Props>();

const emit = defineEmits<{
    'update:modelValue': [value: (number | null)[]];
}>();

const { t } = useI18n();
const { getInitials } = useInitials();
const toast = useToast();
const page = usePage();

const permissions = computed(() => {
    return page.props.auth.can || [];
});

const canCreate = computed(() => {
    // Check if permission string exists in the array
    return Array.isArray(permissions.value)
        ? permissions.value.includes('contact-partners.create')
        : false;
});

const canUpdate = computed(() => {
    return Array.isArray(permissions.value)
        ? permissions.value.includes('contact-partners.update')
        : false;
});

// Local state for partners to avoid page reloads
const localPartners = ref<ContactPartner[]>([...props.partners]);
const createErrors = ref<Record<string, string>>({});
const editErrors = ref<Record<string, string>>({});

// Keep local partners in sync with props
watch(() => props.partners, (newPartners) => {
    localPartners.value = [...newPartners];
}, { deep: true });

// Popover states to track which slot popover is open
const openPopovers = ref([false, false, false]);

// Dialog states
const isCreateDialogOpen = ref(false);
const isEditDialogOpen = ref(false);
const editingPartner = ref<ContactPartner | null>(null);
const creatingForSlot = ref<number | null>(null);

// Get partner for a specific slot by looking up the ID in localPartners
const getPartnerForSlot = (slotIndex: number): ContactPartner | null => {
    const partnerId = props.modelValue[slotIndex];
    if (partnerId === null || partnerId === undefined) return null;
    return localPartners.value.find((p) => p.id === partnerId) || null;
};

// Check if a partner is already selected in any slot
const isPartnerSelected = (partnerId: number): boolean => {
    return props.modelValue.includes(partnerId);
};

// Get filtered partners for a slot (hide already selected ones, unless it's current slot's partner)
const getPartnersListForSlot = (slotIndex: number) => {
    return localPartners.value.filter((partner) => {
        const currentId = props.modelValue[slotIndex];
        // Only hide if selected in ANOTHER slot
        if (currentId == partner.id) return true; // Loose equality
        return !isPartnerSelected(partner.id);
    });
};

const selectPartnerForSlot = (slotIndex: number, partnerId: number | null) => {
    const newIds = [...props.modelValue];
    // Ensure array has at least length to accommodate slotIndex
    while (newIds.length <= slotIndex) {
        newIds.push(null);
    }
    newIds[slotIndex] = partnerId;
    emit('update:modelValue', newIds);
    openPopovers.value[slotIndex] = false;
};

const removePartnerFromSlot = (slotIndex: number) => {
    selectPartnerForSlot(slotIndex, null);
};

const handleCreateClick = (slotIndex: number) => {
    creatingForSlot.value = slotIndex;
    isCreateDialogOpen.value = true;
    openPopovers.value[slotIndex] = false;
};

const handleCreateSubmit = async (data: {
    formData: FormData | Record<string, string | null>;
    imageFile: File | null;
}) => {
    createErrors.value = {};

    try {
        const resData = await contactPartnerApi.create(data.formData);

        if (resData.success && resData.item) {
            // Optimistically update list
            localPartners.value.push(resData.item);

            // Auto-select needed?
            if (creatingForSlot.value !== null) {
                selectPartnerForSlot(creatingForSlot.value, resData.item.id);
            }

            isCreateDialogOpen.value = false;
            creatingForSlot.value = null;
            toast.success(t('offers.toasts.contactPartnerCreated'));
        }
    } catch (error: any) {
        console.error(error);
        if (error.response?.data?.errors) {
            createErrors.value = error.response.data.errors;
        } else {
            toast.error(error.response?.data?.message || t('offers.toasts.errorCreatingContactPartner'));
        }
    }
};

const loadPartnerForEdit = (partner: ContactPartner) => {
    editingPartner.value = partner;
    nextTick(() => {
        isEditDialogOpen.value = true;
    });
};

const handleEditSubmit = async (data: {
    formData: FormData | Record<string, string | null>;
    imageFile: File | null;
}) => {
    if (!editingPartner.value) return;
    editErrors.value = {};

    try {
        // Ensure we send as POST with _method=PUT to support file uploads if needed
        let payload = data.formData;
        if (payload instanceof FormData) {
            payload.append('_method', 'PUT');
        } else {
            payload = { ...payload, _method: 'PUT' };
        }

        const resData = await contactPartnerApi.update(editingPartner.value.id, payload);

        if (resData.success && resData.item) {
            // Update item in local list
            const index = localPartners.value.findIndex(p => p.id === resData.item.id);
            if (index !== -1) {
                localPartners.value[index] = resData.item;
            }

            isEditDialogOpen.value = false;
            editingPartner.value = null;
            toast.success(t('offers.toasts.contactPartnerUpdated'));
        }
    } catch (error: any) {
        console.error(error);
        if (error.response?.data?.errors) {
            editErrors.value = error.response.data.errors;
        } else {
            toast.error(error.response?.data?.message || t('offers.toasts.errorUpdatingContactPartner'));
        }
    }
};

const stepLabel = computed(() => t('offers.steps.partners'));
const stepPrompt = computed(() => t('offers.messages.selectPartnersPrompt'));
const clickToSelectLabel = computed(() => t('offers.messages.clickToSelect'));
const createNewLabel = computed(() => t('contactPartners.actions.create'));
</script>

<template>
    <div class="space-y-8 py-4">
        <!-- Header -->
        <div class="text-center">
            <h3 class="text-2xl font-bold tracking-tight text-foreground">{{ stepLabel }}</h3>
            <p class="mt-2 text-muted-foreground">{{ stepPrompt }}</p>
        </div>

        <!-- 3 Avatar Slots with Transition Magic -->
        <div class="flex items-start justify-center gap-16 py-8">
            <div v-for="slotIndex in 3" :key="slotIndex"
                class="group flex flex-col items-center gap-4 transition-all duration-300">
                <div class="relative">
                    <Popover v-model:open="openPopovers[slotIndex - 1]">
                        <PopoverTrigger as-child>
                            <button type="button"
                                class="relative z-10 flex h-28 w-28 items-center justify-center rounded-full transition-all duration-300 hover:scale-105">
                                <div class="absolute inset-0 rounded-full border-2 border-dashed border-muted-foreground/30 transition-all duration-300 group-hover:border-primary/50 group-hover:bg-primary/5"
                                    :class="{ 'border-solid border-primary bg-primary/10 shadow-lg shadow-primary/20': getPartnerForSlot(slotIndex - 1) }">
                                </div>

                                <Transition name="scale" mode="out-in">
                                    <Avatar v-if="getPartnerForSlot(slotIndex - 1)"
                                        :key="`avatar-${getPartnerForSlot(slotIndex - 1)!.id}`"
                                        class="h-24 w-24 border-2 border-background shadow-sm">
                                        <AvatarImage v-if="getPartnerForSlot(slotIndex - 1)?.imageUrl"
                                            :src="getPartnerForSlot(slotIndex - 1)!.imageUrl!"
                                            :alt="getPartnerForSlot(slotIndex - 1)!.name" class="object-cover" />
                                        <AvatarFallback class="bg-primary/20 text-xl font-bold text-primary">
                                            {{ getInitials(getPartnerForSlot(slotIndex - 1)!.name) }}
                                        </AvatarFallback>
                                    </Avatar>
                                    <div v-else
                                        class="flex h-24 w-24 items-center justify-center rounded-full text-muted-foreground/50 transition-colors group-hover:text-primary/60">
                                        <Plus
                                            class="h-10 w-10 transition-transform group-hover:rotate-90 duration-300" />
                                    </div>
                                </Transition>
                            </button>
                        </PopoverTrigger>

                        <PopoverContent class="w-72 p-0" align="center" side="bottom">
                            <Command>
                                <CommandInput :placeholder="t('common.search') + '...'" />
                                <CommandList>
                                    <CommandEmpty>{{ t('common.messages.noData') }}</CommandEmpty>
                                    <ScrollArea class="max-h-80">
                                        <CommandGroup class="pb-6">
                                            <CommandItem v-if="canCreate" value="create-new"
                                                class="flex cursor-pointer border-b border-muted py-3"
                                                @select="handleCreateClick(slotIndex - 1)">
                                                <UserPlus class="mr-2 h-4 w-4 text-primary" />
                                                <span class="font-semibold text-primary">{{ createNewLabel }}</span>
                                            </CommandItem>

                                            <CommandItem v-for="partner in getPartnersListForSlot(slotIndex - 1)"
                                                :key="partner.id" :value="partner.name"
                                                class="flex cursor-pointer gap-2 py-2"
                                                @select="selectPartnerForSlot(slotIndex - 1, partner.id)">
                                                <Avatar class="h-8 w-8">
                                                    <AvatarImage v-if="partner.imageUrl" :src="partner.imageUrl" />
                                                    <AvatarFallback class="text-[10px]">{{ getInitials(partner.name) }}
                                                    </AvatarFallback>
                                                </Avatar>
                                                <div class="flex flex-col overflow-hidden">
                                                    <span class="truncate font-medium">{{ partner.name }}</span>
                                                    <span v-if="partner.title"
                                                        class="truncate text-[10px] text-muted-foreground">{{
                                                            partner.title
                                                        }}</span>
                                                </div>
                                                <Check v-if="getPartnerForSlot(slotIndex - 1)?.id === partner.id"
                                                    class="ml-auto h-4 w-4 text-primary" />
                                            </CommandItem>
                                        </CommandGroup>
                                    </ScrollArea>
                                </CommandList>
                            </Command>
                        </PopoverContent>
                    </Popover>

                    <!-- Quick Clear Button -->
                    <Transition name="fade">
                        <Button v-if="getPartnerForSlot(slotIndex - 1)" variant="destructive" size="icon"
                            class="absolute -right-1 -top-1 z-20 h-6 w-6 rounded-full shadow-lg"
                            @click="removePartnerFromSlot(slotIndex - 1)">
                            <X class="h-3 w-3" />
                        </Button>
                    </Transition>
                </div>

                <!-- Partner Info Card with Smooth Appear -->
                <Transition name="slide-up">
                    <div v-if="getPartnerForSlot(slotIndex - 1)" class="flex w-48 flex-col items-center text-center">
                        <div class="flex items-center gap-1 group/name">
                            <span class="truncate font-bold text-foreground">
                                {{ getPartnerForSlot(slotIndex - 1)?.name }}
                            </span>
                            <Button v-if="canUpdate" variant="ghost" size="icon"
                                class="h-5 w-5 rounded-full opacity-0 group-hover:opacity-100 group-hover/name:opacity-100 transition-opacity"
                                @click="loadPartnerForEdit(getPartnerForSlot(slotIndex - 1)!)">
                                <Pencil class="h-3 w-3" />
                            </Button>
                        </div>
                        <span class="truncate text-xs text-muted-foreground">
                            {{ getPartnerForSlot(slotIndex - 1)?.title || '...' }}
                        </span>

                        <div class="mt-2 space-y-1 text-xs text-muted-foreground/80">
                            <p v-if="getPartnerForSlot(slotIndex - 1)?.email" class="truncate max-w-full">
                                {{ getPartnerForSlot(slotIndex - 1)?.email }}
                            </p>
                            <p v-if="getPartnerForSlot(slotIndex - 1)?.phone">
                                {{ getPartnerForSlot(slotIndex - 1)?.phone }}
                            </p>
                        </div>
                    </div>
                    <div v-else class="h-20 flex items-center justify-center">
                        <span
                            class="text-xs italic text-muted-foreground/60 group-hover:text-primary/60 transition-colors">{{
                                clickToSelectLabel }}</span>
                    </div>
                </Transition>
            </div>
        </div>

        <!-- Create & Edit Dialogs -->
        <!-- Create & Edit Dialogs -->
        <CreateContactPartnerDialog :open="isCreateDialogOpen" :errors="createErrors"
            @update:open="isCreateDialogOpen = $event" @submit="handleCreateSubmit" />

        <EditContactPartnerDialog v-if="editingPartner" :open="isEditDialogOpen" :errors="editErrors"
            :partner="editingPartner" @update:open="isEditDialogOpen = $event" @submit="handleEditSubmit" />
    </div>
</template>

<style scoped>
/* Transition Magic */
.scale-enter-active,
.scale-leave-active {
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.scale-enter-from,
.scale-leave-to {
    opacity: 0;
    transform: scale(0.5);
}

.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.3s ease-out;
}

.slide-up-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

.slide-up-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
