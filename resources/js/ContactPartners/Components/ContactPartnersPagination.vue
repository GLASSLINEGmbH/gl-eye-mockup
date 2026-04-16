<script setup lang="ts">
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { FileText, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import { computed } from 'vue';

const { t } = useI18n();

interface Props {
    page: number;
    totalPages: number;
    from: number;
    to: number;
    total: number;
    canGoPrev: boolean;
    canGoNext: boolean;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    prev: [];
    next: [];
}>();

const paginationLabel = computed(() => {
    return `${t('common.showing')} ${props.from || 0} ${t('common.to')} ${props.to || 0} ${t('common.of')} ${props.total}`;
});
</script>

<template>
    <Card class="border border-white/5 bg-zinc-900/50 backdrop-blur-xl shadow-lg">
        <CardContent class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/5 text-zinc-400">
                    <FileText class="h-4 w-4" />
                </div>
                <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">
                    {{ paginationLabel }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <Button variant="ghost" size="sm" class="h-8 gap-2 text-zinc-400 hover:text-white hover:bg-white/10"
                    :disabled="!canGoPrev" @click="emit('prev')">
                    <ChevronLeft class="h-4 w-4" />
                    {{ t('common.previous') }}
                </Button>
                <div class="flex items-center gap-2 rounded-lg border border-white/5 bg-black/20 px-3 py-1.5">
                    <span class="text-xs text-zinc-500 font-medium uppercase tracking-wider">{{
                        t('common.page')
                        }}</span>
                    <span class="text-xs font-bold text-white">{{
                        page
                        }}</span>
                    <span class="text-xs text-zinc-500 font-medium uppercase tracking-wider">{{ t('common.of') }}
                        {{ totalPages || 1 }}</span>
                </div>
                <Button variant="ghost" size="sm" class="h-8 gap-2 text-zinc-400 hover:text-white hover:bg-white/10"
                    :disabled="!canGoNext" @click="emit('next')">
                    {{ t('common.next') }}
                    <ChevronRight class="h-4 w-4" />
                </Button>
            </div>
        </CardContent>
    </Card>
</template>

