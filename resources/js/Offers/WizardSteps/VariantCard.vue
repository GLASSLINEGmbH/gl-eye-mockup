<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Card, CardContent, CardFooter } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Plus, Check, ImageIcon } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    variant: any; // Type to be refined
    isSelected?: boolean;
    quantity?: number;
}>();

const emit = defineEmits<{
    (e: 'add'): void;
    (e: 'remove'): void;
    (e: 'update-quantity', value: number): void;
}>();

const { locale, t } = useI18n();

const getLocalizedName = (obj: any) => {
    if (!obj || !obj.name) return '';
    return obj.name[locale.value as string] ?? obj.name['en'] ?? obj.name['de'] ?? '';
};

// Compute dimensions/attributes string
const dimensions = computed(() => {
    // This logic depends on actual attribute structure, keeping it simple for now
    if (!props.variant.attribute_options) return '';
    // Example: "1000mm x 500mm"
    return '';
});

const imageUrl = computed(() => props.variant.image_path || props.variant.product?.main_image);
</script>

<template>
    <Card class="overflow-hidden flex flex-col h-full transition-all hover:shadow-md"
        :class="{ 'border-primary shadow-sm bg-primary/5': isSelected }">
        <div class="aspect-square relative bg-muted flex items-center justify-center p-4">
            <img v-if="imageUrl" :src="imageUrl" :alt="getLocalizedName(variant)"
                class="w-full h-full object-contain mix-blend-multiply" />
            <ImageIcon v-else class="h-10 w-10 text-muted-foreground/30" />

            <div v-if="isSelected" class="absolute top-2 right-2 bg-primary text-primary-foreground rounded-full p-1">
                <Check class="h-4 w-4" />
            </div>
        </div>

        <CardContent class="p-4 flex-1">
            <div class="flex items-start justify-between gap-2 mb-2">
                <h4 class="font-semibold text-sm leading-tight line-clamp-2" :title="getLocalizedName(variant)">
                    {{ getLocalizedName(variant) }}
                </h4>
            </div>
            <p class="text-xs text-muted-foreground">{{ variant.sku }}</p>
            <div class="mt-2 flex flex-wrap gap-1">
                <Badge variant="secondary" class="text-[10px] h-5 px-1.5" v-if="variant.uom">
                    {{ variant.uom.name }}
                </Badge>
            </div>
        </CardContent>

        <CardFooter class="p-3 pt-0 mt-auto">
            <div v-if="isSelected" class="flex items-center gap-2 w-full">
                <div class="flex items-center border rounded-md h-9 bg-background w-full">
                    <button
                        class="px-3 h-full hover:bg-muted text-muted-foreground hover:text-foreground transition-colors"
                        @click.stop="emit('update-quantity', (quantity || 1) - 1)">
                        -
                    </button>
                    <input type="number"
                        class="w-full h-full text-center border-0 bg-transparent text-sm focus:ring-0 p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                        :value="quantity"
                        @input="emit('update-quantity', parseInt(($event.target as HTMLInputElement).value) || 0)" />
                    <button
                        class="px-3 h-full hover:bg-muted text-muted-foreground hover:text-foreground transition-colors"
                        @click.stop="emit('update-quantity', (quantity || 0) + 1)">
                        +
                    </button>
                </div>
            </div>
            <Button v-else variant="outline" size="sm" class="w-full gap-2" @click="emit('add')">
                <Plus class="h-4 w-4" />
                {{ t('common.buttons.add') }}
            </Button>
        </CardFooter>
    </Card>
</template>

