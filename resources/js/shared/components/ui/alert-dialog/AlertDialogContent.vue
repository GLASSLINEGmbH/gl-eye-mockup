<script setup lang="ts">
import { DialogContent } from '@/shared/components/ui/dialog';
import type { HTMLAttributes } from 'vue';

defineProps<{
    class?: HTMLAttributes['class'];
}>();
</script>

<template>
    <DialogContent>
        <slot />
    </DialogContent>
</template>



