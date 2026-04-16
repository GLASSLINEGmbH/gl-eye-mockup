<script setup lang="ts">
import { Button } from '@/shared/components/ui/button';
import type { HTMLAttributes } from 'vue';
import { inject, computed } from 'vue';

const props = defineProps<{
    value: string;
    class?: HTMLAttributes['class'];
}>();

const toggleGroup = inject<{
    type: string;
    value: () => any;
    updateValue: (val: string) => void;
}>('toggleGroup');

const isActive = computed(() => {
    if (!toggleGroup) return false;
    const currentValue = toggleGroup.value();
    if (toggleGroup.type === 'multiple') {
        return Array.isArray(currentValue) && currentValue.includes(props.value);
    }
    return currentValue === props.value;
});

const handleClick = () => {
    toggleGroup?.updateValue(props.value);
};
</script>

<template>
    <Button
        variant="ghost"
        size="sm"
        :class="[
            'h-9 w-10 transition-all',
            isActive ? 'bg-primary text-primary-foreground' : 'hover:bg-muted',
            props.class,
        ]"
        @click="handleClick"
    >
        <slot />
    </Button>
</template>



