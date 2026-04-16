<script setup lang="ts">
import { computed } from 'vue';
import { Package2 } from 'lucide-vue-next';
import { Card, CardContent } from '@/shared/components/ui/card';
import { useLocale } from '@/shared/composables/useLocale';
import type { System } from '../types/Catalog';

const props = defineProps<{
    system: System;
    isSelected: boolean;
    isRetrying?: boolean;
    retryAttempt?: number;
    isFailed?: boolean;
}>();

const emit = defineEmits<{
    select: [id: number];
}>();

const { t, localize } = useLocale();

const systemName = computed(() => localize(props.system.name));
const systemDescription = computed(() =>
    props.system.description ? localize(props.system.description) : null
);
</script>

<template>
    <Card class="cursor-pointer transition-all duration-200 hover:shadow-md mb-3 border-muted-foreground/30" :class="{
        'border-primary bg-primary/10 shadow-sm': isSelected,
        'hover:border-primary/50': !isSelected,
        'opacity-50': isFailed,
    }" @click="emit('select', system.id)">
        <CardContent class="p-3">
            <div class="flex items-start gap-2">
                <!-- System Image/Icon -->
                <div class="w-12 h-12 rounded-md flex items-center justify-center shrink-0 overflow-hidden"
                    :class="system.image ? 'bg-transparent' : 'bg-muted'">
                    <img v-if="system.image" :src="system.image" :alt="systemName" class="w-full h-full object-cover" />
                    <Package2 v-else class="w-6 h-6 text-muted-foreground" />
                </div>

                <!-- System Info -->
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-xs truncate" :class="isSelected ? 'text-primary' : 'text-foreground'">
                        {{ systemName }}
                    </h3>

                    <p v-if="systemDescription" class="text-[11px] text-muted-foreground mt-0.5 line-clamp-1">
                        {{ systemDescription }}
                    </p>

                    <div class="flex items-center gap-2 mt-1.5 text-[11px] text-muted-foreground">
                        <span class="flex items-center gap-1">
                            Total variants:
                            <span class="font-medium">{{ system.variants_count ?? 0 }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Retry/Failed State -->
            <div v-if="isRetrying" class="mt-1.5 text-[11px] text-amber-600 dark:text-amber-400">
                {{ t('catalog.retrying') }} ({{ retryAttempt }})...
            </div>
            <div v-else-if="isFailed" class="mt-1.5 text-[11px] text-destructive">
                {{ t('catalog.loadFailed') }}
            </div>
        </CardContent>
    </Card>
</template>

