<script setup lang="ts">
import { Button } from '@/shared/components/ui/button';
import { DialogClose } from '@/shared/components/ui/dialog';
import type { HTMLAttributes } from 'vue';

defineProps<{
    class?: HTMLAttributes['class'];
    disabled?: boolean;
}>();
</script>

<template>
    <DialogClose as-child>
        <Button variant="outline" :disabled="disabled" :class="class">
            <slot />
        </Button>
    </DialogClose>
</template>



