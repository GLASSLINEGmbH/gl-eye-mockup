<script setup lang="ts">
import { ref } from 'vue'
import { Input } from '@/shared/components/ui/input'
import { Checkbox } from '@/shared/components/ui/checkbox'
import { Button } from '@/shared/components/ui/button'
import { Image as ImageIcon } from 'lucide-vue-next'
import { useI18n } from 'vue-i18n'
import type { Price } from '@/Pricing/Types'

interface Props {
    price: Price
    currency: string
    isChanged: boolean
    isSaving: boolean
    editedAmount: number | null
    editedMinPrice: number | null
    editedActive: boolean | null
    canEditMinimumPrice: boolean
}

interface Emits {
    (e: 'update:amount', value: number | null): void
    (e: 'update:minPrice', value: number | null): void
    (e: 'update:active', value: boolean): void
    (e: 'save'): void
    (e: 'cancel'): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()
const { t } = useI18n()

const imageLoadError = ref(false)

const handleImageError = () => {
    imageLoadError.value = true
}

const handleAmountChange = (event: Event) => {
    const value = (event.target as HTMLInputElement).value
    emit('update:amount', value ? parseFloat(value) : null)
}

const handleMinPriceChange = (event: Event) => {
    const value = (event.target as HTMLInputElement).value
    emit('update:minPrice', value ? parseFloat(value) : null)
}

const handleActiveChange = (value: boolean | 'indeterminate') => {
    if (typeof value === 'boolean') {
        emit('update:active', value)
    }
}
</script>

<template>
    <tr class="transition-colors hover:bg-zinc-50/50 dark:hover:bg-white/5" :class="{
        'bg-yellow-50/50 dark:bg-yellow-950/10': isChanged,
        'opacity-60': !(editedActive ?? price.active),
    }">
        <!-- Image -->
        <td class="px-4 py-3">
            <div class="flex items-center justify-center">
                <div
                    class="relative flex h-12 w-12 items-center justify-center overflow-hidden rounded border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5">
                    <img v-if="price.variant.image_url && !imageLoadError" :src="price.variant.image_url"
                        :alt="price.variant.product.name" class="h-full w-full object-cover"
                        @error="handleImageError" />
                    <ImageIcon v-else class="h-6 w-6 text-zinc-400 dark:text-zinc-500" />
                </div>
            </div>
        </td>

        <!-- Product -->
        <td class="px-4 py-3">
            <div class="flex flex-col">
                <span class="font-medium text-zinc-900 dark:text-white">
                    {{ price.variant.product.name }}
                </span>
                <span class="text-xs text-zinc-500 dark:text-zinc-400">
                    {{ price.variant.product.category.name }}
                </span>
            </div>
        </td>

        <!-- Variant -->
        <td class="px-4 py-3">
            <div class="flex flex-col">
                <span class="text-sm text-zinc-700 dark:text-zinc-300">
                    {{ price.variant.name }}
                </span>
                <span class="font-mono text-xs text-zinc-500 dark:text-zinc-400">
                    {{ price.variant.sku }}
                </span>
            </div>
        </td>

        <!-- Price -->
        <td class="px-4 py-3">
            <div class="flex items-center gap-2">
                <Input :model-value="editedAmount ?? price.amount" @input="handleAmountChange" type="number" step="0.01"
                    min="0"
                    class="h-8 w-32 text-sm bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 dark:focus:border-purple-500 focus:ring-purple-500/20"
                    :class="{
                        'border-yellow-500': isChanged,
                    }" />
                <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ currency }}</span>
            </div>
        </td>

        <!-- Minimum Price -->
        <td class="px-4 py-3">
            <div class="flex items-center gap-2">
                <Input v-if="canEditMinimumPrice"
                    :model-value="editedMinPrice ?? price.minimum_price ?? ''"
                    @input="handleMinPriceChange" type="number" step="0.01"
                    min="0"
                    class="h-8 w-32 text-sm bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 dark:focus:border-purple-500 focus:ring-purple-500/20"
                    :class="{
                        'border-yellow-500': isChanged,
                    }" />
                <span v-else class="text-sm text-zinc-700 dark:text-zinc-300">
                    {{ price.minimum_price ?? '—' }}
                </span>
            </div>
        </td>

        <!-- Active -->
        <td class="px-4 py-3">
            <div class="flex items-center justify-center">
                <div
                    class="flex items-center gap-2 rounded-lg border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 px-3 py-1.5 backdrop-blur-sm">
                    <Checkbox :model-value="editedActive ?? price.active" @update:model-value="handleActiveChange"
                        :id="`active-${price.id}`"
                        class="border-zinc-300 dark:border-white/20 data-[state=checked]:bg-purple-600 data-[state=checked]:border-purple-600" />
                    <label :for="`active-${price.id}`" class="cursor-pointer text-xs font-medium switch-label" :class="(editedActive ?? price.active)
                        ? 'text-zinc-900 dark:text-white'
                        : 'text-zinc-500 dark:text-zinc-400'
                        ">
                        {{
                            (editedActive ?? price.active)
                                ? t('pricing.active')
                                : t('pricing.inactive')
                        }}
                    </label>
                </div>
            </div>
        </td>

        <!-- Actions -->
        <td class="px-4 py-3">
            <div class="flex items-center justify-center gap-2">
                <Button v-if="isChanged" size="sm" variant="default" @click="emit('save')" :disabled="isSaving"
                    class="h-8 text-xs bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90">
                    {{ isSaving ? t('pricing.saving') : t('common.save') }}
                </Button>
                <Button v-if="isChanged" size="sm" variant="ghost" @click="emit('cancel')"
                    class="h-8 text-xs hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-600 dark:text-zinc-400">
                    {{ t('common.cancel') }}
                </Button>
            </div>
        </td>
    </tr>
</template>
