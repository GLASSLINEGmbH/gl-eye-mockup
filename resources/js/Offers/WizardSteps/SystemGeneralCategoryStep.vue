<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import type { Category } from '../Types';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Check, Box } from 'lucide-vue-next';

defineProps<{
    categories: Category[];
    modelValue: number | null;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: number | null): void;
    (e: 'select', category: Category): void;
}>();

const { locale, t } = useI18n();

const getLocalizedName = (category: Category) => {
    return category.name[locale.value as string] ?? category.name['en'] ?? category.name['de'] ?? '';
};

const selectCategory = (category: Category) => {
    emit('update:modelValue', category.id);
    emit('select', category);
};

const stepTitle = computed(() => t('offers.steps.system'));
const stepDescription = computed(() => t('offers.steps.systemDesc'));
const systemsLabel = computed(() => t('common.labels.systems'));
</script>

<template>
    <div class="space-y-8 py-4">
        <div class="text-center">
            <h3 class="text-2xl font-bold tracking-tight text-foreground">{{ stepTitle }}</h3>
            <p class="mt-2 text-muted-foreground">{{ stepDescription }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <Card v-for="category in categories" :key="category.id"
                class="cursor-pointer transition-all hover:border-primary/50 hover:shadow-md relative group overflow-hidden"
                :class="{ 'border-primary shadow-md bg-primary/5': modelValue === category.id }"
                @click="selectCategory(category)">
                <div class="absolute top-3 right-3 opacity-0 transition-opacity bg-primary text-primary-foreground rounded-full p-1 z-10"
                    :class="{ 'opacity-100': modelValue === category.id }">
                    <Check class="w-4 h-4" />
                </div>

                <CardContent class="p-0">
                    <!-- Image Container - Uses aspect ratio for responsive sizing -->
                    <div class="aspect-square bg-muted flex items-center justify-center overflow-hidden">
                        <img v-if="category.image" :src="category.image" :alt="getLocalizedName(category)"
                            class="w-full h-full object-contain scale-200 group-hover:scale-[210%] transition-transform duration-300" />
                        <Box v-else class="w-24 h-24 text-muted-foreground" />
                    </div>

                    <!-- Text Container - Always visible at bottom -->
                    <div class="p-4 bg-zinc-800/90 border-t border-zinc-700">
                        <h4 class="font-bold text-base leading-tight text-white">{{ getLocalizedName(category) }}
                        </h4>
                        <p class="text-sm text-zinc-400 mt-1" v-if="category.collections_count !== undefined">
                            {{ category.collections_count }} {{ systemsLabel }}
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>

