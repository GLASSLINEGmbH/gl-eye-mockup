<script setup lang="ts">
import { useLocale } from '@/shared/composables/useLocale';
import { ChevronRight, Package } from 'lucide-vue-next';
import type { Category } from '../../Types';

// Use shared Category type which covers system category needs
type SystemCategory = Category;

interface Props {
    categories: SystemCategory[];
    systemName?: string | null;
    activeCategoryId?: number | null;
}

const props = withDefaults(defineProps<Props>(), {
    systemName: null,
    activeCategoryId: null,
});

const emit = defineEmits<{
    (e: 'select-category', category: SystemCategory): void;
}>();

const { localize, t } = useLocale();

const isCategoryActive = (categoryId: number): boolean => {
    return props.activeCategoryId === categoryId;
};
</script>

<template>
    <div class="grid w-full gap-6" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr))">
        <button v-for="cat in categories" :key="cat.id" type="button" :class="[
            'group relative cursor-pointer overflow-hidden rounded-xl text-left transition-all duration-150 focus:outline-none',
            isCategoryActive(cat.id)
                ? 'z-10 scale-105 border-2 border-primary shadow-lg'
                : 'border border-zinc-200 dark:border-white/10 hover:scale-[1.02] hover:shadow-lg bg-zinc-100/50 dark:bg-zinc-900/50',
        ]" :style="cat.main_image_path
            ? {
                backgroundImage: `url(${cat.main_image_path})`,
                backgroundSize: '170%',
                backgroundPosition: 'center',
                backgroundRepeat: 'no-repeat',
            }
            : {}
            " @click="emit('select-category', cat)">
            <div class="absolute inset-0 bg-black/30 dark:bg-black/40" v-if="cat.main_image_path"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-zinc-200/50 to-zinc-100/50 dark:from-muted/40 dark:to-muted/20"
                v-else></div>
            <div class="relative z-10 flex h-64 w-full flex-col justify-between">
                <div class="p-4">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-black/10 dark:border-white/30 bg-white/40 dark:bg-white/20 px-4 py-2 shadow-sm backdrop-blur-sm">
                        <Package class="h-5 w-5 shrink-0 text-zinc-600 dark:text-white/80" />
                        <span v-if="props.systemName" class="text-sm font-medium text-zinc-900 dark:text-white/90">
                            <span>{{ props.systemName.split(' ')[0] }}</span>
                            <span v-if="props.systemName.split(' ').length > 1" class="text-blue-300">
                                {{
                                    props.systemName
                                        .split(' ')
                                        .slice(1)
                                        .join(' ')
                                }}</span>
                        </span>
                    </div>
                </div>
                <div class="p-4 bg-zinc-900/60 dark:bg-black/40 backdrop-blur-md">
                    <div class="inline-flex w-full items-center gap-2 px-3 py-1.5">
                        <Package class="h-4 w-4 shrink-0 text-white/80" />
                        <span class="flex-1 text-sm font-medium text-white/90">{{ localize(cat.name) }}</span>
                        <span class="text-sm font-medium text-white/70">
                            {{ (cat.variant_count || cat.products?.length || 0) }}
                            {{
                                (cat.variant_count || cat.products?.length || 0) === 1
                                    ? t('catalog.variant')
                                    : t('catalog.variantPlural')
                            }}
                        </span>
                        <ChevronRight class="h-4 w-4 text-white/80 transition-transform group-hover:translate-x-0.5" />
                    </div>
                </div>
            </div>
        </button>
    </div>
</template>
