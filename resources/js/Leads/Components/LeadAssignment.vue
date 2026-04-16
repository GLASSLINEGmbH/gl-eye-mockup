<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { router } from '@inertiajs/vue3';
import { Check, ChevronsUpDown } from 'lucide-vue-next';
import { cn } from '@/shared/lib/utils';
import { Button } from '@/shared/components/ui/button';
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
import { Badge } from '@/shared/components/ui/badge';
import { assign as assignAction } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';
import type { LeadUser } from '@/Leads/types';

const props = defineProps<{
    leadId: number;
    assignedUsers: LeadUser[];
    availableUsers: LeadUser[];
}>();

const { t } = useI18n();

const open = ref(false);
const selectedUserIds = ref<number[]>(props.assignedUsers.map(u => u.id));

// Sync local state when props change (e.g. after update)
watch(() => props.assignedUsers, (newVal) => {
    selectedUserIds.value = newVal.map(u => u.id);
}, { deep: true });

const toggleUser = (userId: number) => {
    if (selectedUserIds.value.includes(userId)) {
        selectedUserIds.value = selectedUserIds.value.filter(id => id !== userId);
    } else {
        selectedUserIds.value.push(userId);
    }
    submit();
};

const submit = () => {
    router.patch(assignAction.url(props.leadId), {
        user_ids: selectedUserIds.value,
    }, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            // Toast?
        }
    });
};



const selectedUsers = computed(() => {
    // If we have full user objects in availableUsers, map properly
    // But assignedUsers might have updated data?
    // We should allow showing users that might not be in availableUsers (e.g. disabled)?
    // Ideally map from IDs to Objects
    return selectedUserIds.value.map(id => {
        return props.availableUsers.find(u => u.id === id) || props.assignedUsers.find(u => u.id === id) || { id, name: 'Unknown User' };
    });
});
</script>

<template>
    <Popover v-model:open="open">
        <PopoverTrigger as-child>
            <Button variant="outline" role="combobox" :aria-expanded="open" class="w-full justify-between h-auto min-h-[40px] px-3 py-2 bg-background hover:bg-zinc-100 dark:hover:bg-zinc-800">
                 <div class="flex flex-wrap gap-1 text-left">
                    <span v-if="selectedUsers.length === 0" class="text-muted-foreground font-normal">
                        {{ t('leads.assignment.not_assigned') }}
                    </span>
                    <Badge v-for="user in selectedUsers" :key="user.id" variant="secondary" class="mr-1 mb-1">
                        {{ user.name }}
                    </Badge>
                 </div>
                 <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
            </Button>
        </PopoverTrigger>
        <PopoverContent class="w-[--radix-popover-trigger-width] p-0" align="start">
            <Command>
                <CommandInput :placeholder="t('leads.assignment.search_placeholder')" />
                <CommandEmpty>{{ t('leads.assignment.no_employee_found') }}</CommandEmpty>
                <CommandList>
                    <CommandGroup>
                        <CommandItem
                            v-for="user in availableUsers"
                            :key="user.id"
                            :value="user.name"
                            @select="() => { toggleUser(user.id); }"
                        >
                            <Check
                                :class="cn(
                                    'mr-2 h-4 w-4',
                                    selectedUserIds.includes(user.id) ? 'opacity-100' : 'opacity-0'
                                )"
                            />
                            {{ user.name }}
                        </CommandItem>
                    </CommandGroup>
                </CommandList>
            </Command>
        </PopoverContent>
    </Popover>
</template>
