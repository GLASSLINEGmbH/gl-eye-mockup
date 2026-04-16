<script lang="ts">
import { defineComponent, ref, PropType, watch } from 'vue';
import { Button } from '@/shared/components/ui/button';
import { Calendar } from 'lucide-vue-next';
import type { DateRange } from '../Types';

export default defineComponent({
    name: 'DateRangePicker',
    components: {
        Button,
        Calendar,
    },
    props: {
        modelValue: {
            type: Object as PropType<DateRange>,
            required: true,
        },
    },
    emits: ['update:modelValue', 'update:preset', 'update:custom'],
    setup(props, { emit }) {
        const customStart = ref(props.modelValue.start);
        const customEnd = ref(props.modelValue.end);

        watch(() => props.modelValue, (value) => {
            customStart.value = value.start;
            customEnd.value = value.end;
        }, { deep: true });

        const applyCustomRange = () => {
            if (!customStart.value || !customEnd.value) {
                return;
            }

            emit('update:custom', customStart.value, customEnd.value);
        };

        return {
            customStart,
            customEnd,
            applyCustomRange,
        };
    },
});
</script>

<template>
    <div class="flex flex-col gap-3 rounded-2xl border border-border/60 bg-background/80 p-4 backdrop-blur sm:flex-row sm:items-end sm:justify-between">
        <div class="flex items-center gap-2">
            <Calendar class="h-5 w-5 text-muted-foreground" />
            <span class="text-sm font-medium">Zeitraum</span>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <label class="flex flex-col gap-1 text-sm text-muted-foreground">
                <span>Von</span>
                <input
                    v-model="customStart"
                    type="date"
                    class="h-10 rounded-md border border-input bg-background px-3 text-foreground"
                />
            </label>
            <label class="flex flex-col gap-1 text-sm text-muted-foreground">
                <span>Bis</span>
                <input
                    v-model="customEnd"
                    type="date"
                    class="h-10 rounded-md border border-input bg-background px-3 text-foreground"
                />
            </label>
            <Button type="button" @click="applyCustomRange">
                Anwenden
            </Button>
        </div>
    </div>
</template>
