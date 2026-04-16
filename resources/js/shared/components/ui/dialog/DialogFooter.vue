<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { cn } from "@/shared/lib/utils"

const props = withDefaults(defineProps<{ class?: HTMLAttributes["class"] }>(), {
  class: '',
})
</script>

<template>
  <div
    data-slot="dialog-footer"
    :class="cn('flex flex-col-reverse gap-2 sm:flex-row sm:justify-end', props.class || '')"
  >
    <slot />
  </div>
</template>

