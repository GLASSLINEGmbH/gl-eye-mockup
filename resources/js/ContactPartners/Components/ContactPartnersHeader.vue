<script setup lang="ts">
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { User as UserIcon, UserPlus as UserPlusIcon, Sparkles } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Props {
    total: number;
    canCreate?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    canCreate: false,
});

const emit = defineEmits<{
    'create-click': [];
}>();
</script>

<template>
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="space-y-1">
            <h1 class="text-xl font-bold text-zinc-900 dark:text-white tracking-tight">
                {{ t('contactPartners.overview') }}
            </h1>
            <div class="flex items-center gap-3">
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">
                    {{ t('contactPartners.description') }}
                </p>
                <Badge variant="outline"
                    class="gap-1.5 border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400 px-2 py-0.5 h-6 text-[10px] font-bold uppercase tracking-wider">
                    <Sparkles class="h-3 w-3 text-purple-500 dark:text-purple-400" />
                    <span class="text-zinc-900 dark:text-white">{{ total.toLocaleString('de-DE') }}</span>
                    {{ t('contactPartners.stats.totalContactPartners') }}
                </Badge>
            </div>
        </div>

        <div v-if="canCreate" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <Button
                class="bg-white dark:bg-zinc-900 border-zinc-200 dark:border-white/5 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-50 dark:hover:bg-zinc-800 font-bold h-9 border"
                @click="emit('create-click')">
                <UserPlusIcon class="h-4 w-4 mr-2" />
                {{ t('contactPartners.actions.add') }}
            </Button>
        </div>
    </div>
</template>

