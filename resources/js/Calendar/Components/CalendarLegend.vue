<template>
    <Card class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardContent class="p-4">
            <div class="flex flex-wrap gap-4">
                <div
                    v-for="eventType in eventTypes"
                    :key="eventType.value"
                    class="flex items-center gap-2"
                >
                    <div
                        class="w-3 h-3 rounded-full"
                        :style="{ backgroundColor: eventType.color }"
                    />
                    <span class="text-sm text-muted-foreground">{{ eventType.label }}</span>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { Card, CardContent } from '@/shared/components/ui/card';
import type { EventType } from '@/Calendar/Types/CalendarEvent';

interface Props {
    eventTypes: EventType[];
}

defineProps<Props>();
</script>
