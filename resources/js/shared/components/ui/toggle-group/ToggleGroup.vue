<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { provide } from 'vue';

const props = defineProps<{
    type?: 'single' | 'multiple';
    modelValue?: string | string[];
    class?: HTMLAttributes['class'];
}>();

const emits = defineEmits<{
    'update:modelValue': [value: string | string[] | undefined];
}>();

provide('toggleGroup', {
    type: props.type || 'single',
    value: () => props.modelValue,
    updateValue: (itemValue: string) => {
        if (props.type === 'multiple') {
            const current = Array.isArray(props.modelValue) ? props.modelValue : [];
            const newValue = current.includes(itemValue)
                ? current.filter((v) => v !== itemValue)
                : [...current, itemValue];
            emits('update:modelValue', newValue);
        } else {
            const newValue = props.modelValue === itemValue ? undefined : itemValue;
            emits('update:modelValue', newValue);
        }
    },
});
</script>

<template>
    <div :class="['flex items-center gap-1', props.class]">
        <slot />
    </div>
</template>



