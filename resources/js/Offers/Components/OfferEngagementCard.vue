<template>
    <Card
        class="group relative overflow-hidden transition-all duration-500 border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl hover:border-blue-500/30 dark:hover:border-blue-500/30 rounded-3xl"
    >
        <!-- Blue left-accent border if viewed -->
        <div
            v-if="viewCount > 0"
            class="absolute left-0 top-0 bottom-0 w-1.5 bg-blue-500/50 z-10"
        />

        <CardContent class="p-6">
            <div class="flex items-center gap-4">
                <!-- Icon box -->
                <div
                    :class="[
                        'flex h-12 w-12 items-center justify-center rounded-2xl transition-all duration-500 group-hover:scale-110',
                        viewCount > 0
                            ? 'bg-blue-500/10 text-blue-600 dark:text-blue-400 ring-1 ring-blue-500/20 shadow-lg shadow-blue-500/5'
                            : 'bg-zinc-500/10 text-zinc-500 ring-1 ring-zinc-500/10'
                    ]"
                >
                    <Eye class="h-6 w-6" />
                </div>

                <div class="flex-1 space-y-1">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 group-hover:text-blue-500 transition-colors">
                        {{ t('offers.labels.clientEngagement') }}
                    </p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-black tracking-tighter text-zinc-900 dark:text-white leading-none">
                            {{ viewCount }}
                        </span>
                        <span class="text-[11px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">
                            {{ t('offers.labels.views') }}
                        </span>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-1">
                        {{ t('offers.labels.lastViewed') }}
                    </p>
                    <p class="text-xs font-bold text-zinc-600 dark:text-zinc-400">
                        {{ viewedAt ? formatRelative(viewedAt) : t('offers.messages.notYetViewed') }}
                    </p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Eye } from 'lucide-vue-next';
import { formatRelative } from '@/shared/lib/formatters';

const { t } = useI18n();

defineProps<{
    viewCount: number;
    viewedAt: string | null;
}>();
</script>
