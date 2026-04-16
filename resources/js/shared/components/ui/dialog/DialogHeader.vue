<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { cn } from "@/shared/lib/utils"

const props = withDefaults(defineProps<{
  class?: HTMLAttributes["class"]
}>(), {
  class: '',
})
</script>

<template>
  <div
    data-slot="dialog-header"
    :class="cn('flex flex-col gap-2 text-center sm:text-left', props.class || '')"
  >
    <slot />
  </div>
</template>

