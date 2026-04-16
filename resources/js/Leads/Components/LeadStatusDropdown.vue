<script setup lang="ts">
import { Button } from '@/shared/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';
import { router } from '@inertiajs/vue3';
import { Check, ChevronDown } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import { computed } from 'vue';
import { updateStatus as updateStatusAction } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';

const props = defineProps<{
    modelValue: string;
    leadId: number;
}>();

const emit = defineEmits(['update:modelValue']);

// Status configuration (matches LeadList.vue logic)
const statusConfig = (status: string) => {
    const configs: Record<string, any> = {
        new: { label: 'Neu', color: 'bg-blue-500/10 text-blue-400 border border-blue-500/20 hover:bg-blue-500/20' },
        in_progress: { label: 'In Bearbeitung', color: 'bg-purple-500/10 text-purple-400 border border-purple-500/20 hover:bg-purple-500/20' },
        interested: { label: 'Interessiert', color: 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20 hover:bg-yellow-500/20' },
        no_interest: { label: 'Kein Interesse', color: 'bg-zinc-500/10 text-zinc-400 border border-zinc-500/20 hover:bg-zinc-500/20' },
        converted: { label: 'Konvertiert', color: 'bg-green-500/10 text-green-400 border border-green-500/20 hover:bg-green-500/20' },
    };
    return configs[status] || { label: status, color: 'bg-zinc-500/10 text-zinc-400 border border-zinc-500/20' };
};

const handleStatusChange = (newStatus: string) => {
    router.patch(
        updateStatusAction.url(props.leadId),
        { status: newStatus },
        {
            preserveScroll: true,
            only: ['lead', 'activities'],
            onSuccess: () => {
                toast.success('Status aktualisiert');
                emit('update:modelValue', newStatus);
            },
        }
    );
};

const currentConfig = computed(() => statusConfig(props.modelValue));
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button variant="outline" size="sm" :class="[currentConfig.color, 'font-bold h-9 w-full justify-between']">
                {{ currentConfig.label }}
                <ChevronDown class="ml-2 h-4 w-4 opacity-50" />
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end">
            <DropdownMenuItem @click="handleStatusChange('new')">
                <Check v-if="modelValue === 'new'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Neu
            </DropdownMenuItem>
            <DropdownMenuItem @click="handleStatusChange('in_progress')">
                <Check v-if="modelValue === 'in_progress'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                In Bearbeitung
            </DropdownMenuItem>
            <DropdownMenuItem @click="handleStatusChange('interested')">
                <Check v-if="modelValue === 'interested'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Interessiert
            </DropdownMenuItem>
            <DropdownMenuItem @click="handleStatusChange('no_interest')">
                <Check v-if="modelValue === 'no_interest'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Kein Interesse
            </DropdownMenuItem>
            <DropdownMenuItem @click="handleStatusChange('converted')">
                <Check v-if="modelValue === 'converted'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Konvertiert
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
