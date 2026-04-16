<script setup lang="ts">
import { computed } from 'vue';
import { Package, Pencil } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import { Badge } from '@/shared/components/ui/badge';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent } from '@/shared/components/ui/card';
import { useLocale } from '@/shared/composables/useLocale';
import { formatNumber } from '@/shared/lib/formatters';
import type { Product, ProductVariant } from '../types/Catalog';

const props = defineProps<{
    variant: ProductVariant;
    product: Product;
}>();

const emit = defineEmits<{
    (e: 'view-details', id: number): void;
    (e: 'add-to-offer', id: number): void;
    (e: 'edit-name', variant: ProductVariant): void;
}>();

const { t, localize } = useLocale();
const page = usePage();

const canTranslateCatalog = computed(() => (page.props.auth as any)?.can?.['catalog.translate'] || false);

const variantName = computed(() => {
    if (props.variant.name) {
        return localize(props.variant.name);
    }
    return localize(props.product.name);
});

const displayAttributes = computed(() => {
    if (!props.variant.selected_options) return [];
    // Show all attributes including filterable ones
    return props.variant.selected_options;
});

const imageSrc = computed(() => {
    return props.variant.image_path || props.product.main_image || props.product.image_path;
});

const formatValue = (val: any) => {
    const num = Number(val);
    if (!isNaN(num) && typeof val !== 'boolean' && val !== '' && val !== null) {
        return parseFloat(num.toFixed(2));
    }
    return val;
};
</script>

<template>
    <Card class="group max-w-[300px] w-full hover:shadow-lg transition-all duration-200 border-muted-foreground/30">
        <CardContent class="p-4">
            <div class="flex flex-col gap-3">
                <!-- Product Image -->
                <div class="aspect-[4/3] w-full rounded-lg overflow-hidden bg-muted">
                    <img v-if="imageSrc" :src="imageSrc" :alt="variantName"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" />
                    <div v-else class="w-full h-full flex items-center justify-center">
                        <Package class="w-12 h-12 text-muted-foreground" />
                    </div>
                </div>

                <!-- Product Info -->
                <div>
                    <!-- Variant name with edit button -->
                    <div class="flex items-center gap-1">
                        <h3 class="font-semibold text-sm line-clamp-2 leading-snug flex-1">
                            {{ variantName }}
                        </h3>

                        <!-- Edit button (only for authorized users) -->
                        <Button
                            v-if="canTranslateCatalog"
                            variant="ghost"
                            size="icon"
                            class="h-6 w-6 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity"
                            @click.stop="$emit('edit-name', variant)"
                            :title="t('catalog.editVariantName')"
                        >
                            <Pencil class="h-3 w-3" />
                        </Button>
                    </div>

                    <p class="text-xs text-muted-foreground mt-1">
                        {{ t('catalog.sku') }}: <span class="font-mono">{{ variant.sku }}</span>
                    </p>
                    <p v-if="variant.uom" class="text-xs text-muted-foreground">
                        {{ t('catalog.unit') }}: {{ variant.uom.symbol }}
                    </p>
                </div>

                <!-- Price -->
                <div v-if="variant.price" class="mt-2 text-base font-bold text-foreground">
                    {{ variant.price.currency }} {{ formatNumber(variant.price.amount) }} <span
                        class="text-xs font-normal text-muted-foreground">/ {{ variant.uom.symbol }}</span>
                </div>

                <!-- Attributes -->
                <div v-if="displayAttributes.length" class="flex flex-col gap-1 items-start mt-2">
                    <Badge v-for="attr in displayAttributes" :key="attr.attribute_code" variant="secondary"
                        class="text-xs px-2 py-0.5">
                        {{ localize(attr.attribute_name) }}: {{ formatValue(attr.label || attr.value) }}
                    </Badge>
                </div>

                <!-- Actions -->
                <div class="flex gap-2 mt-auto pt-2">
                    <Button size="sm" variant="outline" class="flex-1 h-8 text-xs"
                        @click="$emit('view-details', variant.id)">
                        {{ t('catalog.viewDetails') }}
                    </Button>
                    <Button size="sm" variant="default" class="flex-1 h-8 text-xs"
                        @click="$emit('add-to-offer', variant.id)">
                        {{ t('catalog.addToOffer') }}
                    </Button>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
