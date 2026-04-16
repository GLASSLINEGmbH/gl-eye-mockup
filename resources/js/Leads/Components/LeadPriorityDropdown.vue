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

const props = defineProps<{
    modelValue: string;
    leadId: number;
}>();

const emit = defineEmits(['update:modelValue']);

// Priority configuration
const priorityConfig = (priority: string) => {
    const configs: Record<string, any> = {
        low: { label: 'Niedrig', color: 'bg-zinc-500/10 text-zinc-500 border border-zinc-500/20 hover:bg-zinc-500/20' },
        medium: { label: 'Mittel', color: 'bg-orange-500/10 text-orange-500 border border-orange-500/20 hover:bg-orange-500/20' },
        high: { label: 'Hoch', color: 'bg-red-500/10 text-red-500 border border-red-500/20 hover:bg-red-500/20' },
        very_high: { label: 'Sehr hoch', color: 'bg-red-950/30 text-red-600 border border-red-500/50 hover:bg-red-950/40 animate-pulse' },
    };
    return configs[priority] || { label: priority, color: 'bg-muted text-muted-foreground' };
};

const handlePriorityChange = (newPriority: string) => {
    router.patch(
        `/leads/${props.leadId}/priority`,
        { priority: newPriority },
        {
            preserveScroll: true,
            only: ['lead', 'activities'],
            onSuccess: () => {
                toast.success('Priorität aktualisiert');
                emit('update:modelValue', newPriority);
            },
        }
    );
};

const currentConfig = computed(() => priorityConfig(props.modelValue));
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
            <DropdownMenuItem @click="handlePriorityChange('low')">
                <Check v-if="modelValue === 'low'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Niedrig
            </DropdownMenuItem>
            <DropdownMenuItem @click="handlePriorityChange('medium')">
                <Check v-if="modelValue === 'medium'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Mittel
            </DropdownMenuItem>
            <DropdownMenuItem @click="handlePriorityChange('high')">
                <Check v-if="modelValue === 'high'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Hoch
            </DropdownMenuItem>
            <DropdownMenuItem @click="handlePriorityChange('very_high')">
                <Check v-if="modelValue === 'very_high'" class="mr-2 h-4 w-4" />
                <span v-else class="mr-6"></span>
                Sehr hoch
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
