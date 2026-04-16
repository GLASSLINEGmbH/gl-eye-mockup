<script setup lang="ts">
import { Dialog } from '@/shared/components/ui/dialog';
import type { HTMLAttributes } from 'vue';

const props = defineProps<{
    open?: boolean;
    class?: HTMLAttributes['class'];
}>();

const emits = defineEmits<{
    'update:open': [value: boolean];
}>();
</script>

<template>
    <Dialog :open="props.open" @update:open="emits('update:open', $event)">
        <slot />
    </Dialog>
</template>



