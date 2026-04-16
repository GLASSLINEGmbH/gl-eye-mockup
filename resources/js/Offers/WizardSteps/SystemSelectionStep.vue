<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import type { System } from '../Types';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Check, Package } from 'lucide-vue-next';

defineProps<{
    systems: System[];
    modelValue: number | null;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: number | null): void;
    (e: 'select', system: System): void;
}>();

const { locale, t } = useI18n();

const getLocalizedName = (system: System) => {
    return system.name[locale.value as string] ?? system.name['en'] ?? system.name['de'] ?? '';
};

const getLocalizedDescription = (system: System) => {
    if (!system.description) return '';
    return system.description[locale.value as string] ?? system.description['en'] ?? system.description['de'] ?? '';
};

const selectSystem = (system: System) => {
    emit('update:modelValue', system.id);
    emit('select', system);
};

const stepTitle = computed(() => t('offers.steps.selectSystem'));
const stepDescription = computed(() => t('offers.steps.selectSystemDesc'));
const noDataMessage = computed(() => t('common.messages.noData'));
</script>

<template>
    <div class="space-y-8 py-4">
        <div class="text-center">
            <h3 class="text-2xl font-bold tracking-tight text-foreground">{{ stepTitle }}</h3>
            <p class="mt-2 text-muted-foreground">{{ stepDescription }}</p>
        </div>

        <div v-if="systems.length === 0"
            class="text-center py-12 text-muted-foreground border-2 border-dashed rounded-xl">
            {{ noDataMessage }}
        </div>

        <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <Card v-for="system in systems" :key="system.id"
                class="cursor-pointer transition-all hover:border-primary/50 hover:shadow-md relative overflow-hidden group"
                :class="{ 'border-primary shadow-md bg-primary/5': modelValue === system.id }"
                @click="selectSystem(system)">
                <div class="absolute top-3 right-3 opacity-0 transition-opacity bg-primary text-primary-foreground rounded-full p-1 z-10"
                    :class="{ 'opacity-100': modelValue === system.id }">
                    <Check class="w-4 h-4" />
                </div>

                <CardContent class="p-0">
                    <!-- Image Container -->
                    <div class="aspect-square bg-muted/30 flex items-center justify-center overflow-hidden p-8">
                        <img v-if="system.image" :src="system.image" :alt="getLocalizedName(system)"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-110 drop-shadow-xl" />
                        <Package v-else class="w-24 h-24 text-muted-foreground/30" />
                    </div>

                    <!-- Text Container -->
                    <div class="p-5 border-t border-border/50 bg-card/50">
                        <div class="space-y-1.5">
                            <h4 class="font-bold text-lg leading-tight">{{ getLocalizedName(system) }}</h4>
                            <p class="text-sm text-muted-foreground line-clamp-2"
                                v-if="getLocalizedDescription(system)">
                                {{ getLocalizedDescription(system) }}
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>

