<script setup lang="ts">
import type { ListboxContentProps } from "reka-ui"
import type { HTMLAttributes } from "vue"
import { reactiveOmit } from "@vueuse/core"
import { ListboxContent, useForwardProps } from "reka-ui"
import { cn } from "@/shared/lib/utils"
import { ScrollArea } from "@/shared/components/ui/scroll-area"

const props = defineProps<ListboxContentProps & { class?: HTMLAttributes["class"] }>()

const delegatedProps = reactiveOmit(props, "class")

const forwarded = useForwardProps(delegatedProps)
</script>

<template>
  <ListboxContent data-slot="command-list" v-bind="forwarded" :class="cn('max-h-[300px] overflow-hidden', props.class)">
    <ScrollArea class="max-h-[300px] w-full">
      <div role="presentation" class="p-1">
        <slot />
      </div>
    </ScrollArea>
  </ListboxContent>
</template>

