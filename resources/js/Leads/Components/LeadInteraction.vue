<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Phone, Mail } from 'lucide-vue-next';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { updateInteraction as updateInteractionAction } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';

const props = defineProps<{
    leadId: number;
    interaction?: {
        called: boolean;
        emailed: boolean;
    };
}>();

const updateInteraction = (field: 'called' | 'emailed', value: boolean) => {
    const payload = {
        called: field === 'called' ? value : props.interaction?.called || false,
        emailed: field === 'emailed' ? value : props.interaction?.emailed || false,
    };

    router.patch(updateInteractionAction.url(props.leadId), payload, {
        preserveScroll: true,
        only: ['lead'],
    });
};
</script>

<template>
    <Card
        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader class="border-b border-border bg-muted/50 dark:bg-white/5 pb-3 h-14 flex items-center">
            <CardTitle
                class="flex items-center pt-6 gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground">
                <Phone class="h-4 w-4" />
                Interaktion
            </CardTitle>
        </CardHeader>
        <CardContent class="pt-6 pb-6">
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <Checkbox :id="`called-${leadId}`" :model-value="interaction?.called"
                        @update:modelValue="(val: boolean | 'indeterminate') => updateInteraction('called', val === true)" />
                    <label :for="`called-${leadId}`"
                        class="flex items-center gap-2 text-sm font-medium leading-none text-foreground cursor-pointer">
                        <Phone class="h-3.5 w-3.5 text-muted-foreground" />
                        Angerufen
                    </label>
                </div>

                <div class="flex items-center space-x-3">
                    <Checkbox :id="`emailed-${leadId}`" :model-value="interaction?.emailed"
                        @update:modelValue="(val: boolean | 'indeterminate') => updateInteraction('emailed', val === true)" />
                    <label :for="`emailed-${leadId}`"
                        class="flex items-center gap-2 text-sm font-medium leading-none text-foreground cursor-pointer">
                        <Mail class="h-3.5 w-3.5 text-muted-foreground" />
                        E-Mail geschrieben
                    </label>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
