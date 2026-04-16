<template>
    <Card class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardContent class="p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <Button variant="outline" size="icon" @click="$emit('previous')">
                        <ChevronLeft class="h-4 w-4" />
                    </Button>
                    <Button variant="outline" size="icon" @click="$emit('next')">
                        <ChevronRight class="h-4 w-4" />
                    </Button>
                    <Button variant="outline" size="sm" @click="$emit('today')" class="ml-2">
                        {{ t('calendar.today') }}
                    </Button>
                </div>
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                    {{ monthLabel }}
                </h2>
                <div class="flex items-center gap-2">
                    <Button
                        v-for="option in viewOptions"
                        :key="option.value"
                        :variant="currentView === option.value ? 'default' : 'outline'"
                        size="sm"
                        @click="$emit('update:currentView', option.value)"
                    >
                        {{ option.label }}
                    </Button>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

import type { CalendarView } from '@/Calendar/Types/CalendarEvent';

interface Props {
    currentDate: Date;
    currentView: CalendarView;
}

const props = defineProps<Props>();

defineEmits<{
    previous: [];
    next: [];
    today: [];
    'update:currentView': [value: CalendarView];
}>();

const { t } = useI18n();

const monthLabel = computed(() => {
    return props.currentDate.toLocaleDateString('default', {
        month: 'long',
        year: 'numeric',
    });
});

const viewOptions = computed(() => [
    { value: 'month' as const, label: t('calendar.month') },
    { value: 'week' as const, label: t('calendar.week') },
    { value: 'day' as const, label: t('calendar.day') },
    { value: 'gantt' as const, label: t('calendar.gantt') },
]);
</script>
