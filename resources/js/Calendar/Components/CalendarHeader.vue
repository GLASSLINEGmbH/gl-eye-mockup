<template>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
                {{ t('calendar.title') }}
            </h1>
            <p class="text-sm text-muted-foreground mt-1">
                {{ t('calendar.description') }}
            </p>
        </div>
        <Button @click="$emit('create')" class="gap-2">
            <Plus class="h-4 w-4" />
            {{ t('calendar.create_event') }}
        </Button>
    </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Button } from '@/shared/components/ui/button';
import { Plus } from 'lucide-vue-next';

defineEmits<{
    create: [];
}>();

const { t } = useI18n();
</script>
