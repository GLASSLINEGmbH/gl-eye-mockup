<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { Input } from '@/shared/components/ui/input'
import { Checkbox } from '@/shared/components/ui/checkbox'
import { Button } from '@/shared/components/ui/button'
import { Image as ImageIcon, Package } from 'lucide-vue-next'
import type { CustomProductPrice } from '@/Pricing/Types'

interface Props {
    customProducts: CustomProductPrice[]
    currency: string
    priceListId: number
    canEditMinimumPrice: boolean
}

const props = defineProps<Props>()
const { t } = useI18n()

// Track edited values
const editedPrices = reactive<Record<number, number>>({})
const editedMinPrices = reactive<Record<number, number>>({})
const editedActive = reactive<Record<number, boolean>>({})
const savingProducts = ref<Set<number>>(new Set())

const isChanged = (id: number): boolean => {
    return id in editedPrices || id in editedMinPrices || id in editedActive
}

const isSaving = (id: number): boolean => {
    return savingProducts.value.has(id)
}

const handlePriceChange = (id: number, event: Event) => {
    const value = (event.target as HTMLInputElement).value
    if (value) {
        editedPrices[id] = parseFloat(value)
    } else {
        delete editedPrices[id]
    }
}

const handleMinPriceChange = (id: number, event: Event) => {
    const value = (event.target as HTMLInputElement).value
    if (value) {
        editedMinPrices[id] = parseFloat(value)
    } else {
        delete editedMinPrices[id]
    }
}

const handleActiveChange = (id: number, value: boolean | 'indeterminate') => {
    if (typeof value === 'boolean') {
        editedActive[id] = value
    }
}

const cancelEdit = (id: number) => {
    delete editedPrices[id]
    delete editedMinPrices[id]
    delete editedActive[id]
}

const saveProduct = (product: CustomProductPrice) => {
    savingProducts.value.add(product.id)

    const data: Record<string, number | boolean> = {}
    if (product.id in editedPrices) {
        data.unit_price = editedPrices[product.id]
    }
    if (product.id in editedMinPrices) {
        data.minimum_price = editedMinPrices[product.id]
    }
    if (product.id in editedActive) {
        data.active = editedActive[product.id]
    }

    router.patch(
        `/pricing/${props.priceListId}/custom-products/${product.id}`,
        data,
        {
            preserveScroll: true,
            onSuccess: () => {
                cancelEdit(product.id)
                savingProducts.value.delete(product.id)
            },
            onError: () => {
                savingProducts.value.delete(product.id)
            },
        }
    )
}

const imageLoadErrors = reactive<Record<number, boolean>>({})
</script>

<template>
    <div v-if="customProducts.length > 0" class="mt-8">
        <div class="flex items-center gap-3 mb-4">
            <Package class="h-5 w-5 text-purple-500" />
            <h3 class="text-lg font-semibold text-zinc-900 dark:text-white">
                {{ t('pricing.workspaceCustomProducts') }}
            </h3>
            <span class="text-sm text-zinc-500 dark:text-zinc-400">
                ({{ customProducts.length }})
            </span>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-white/10 bg-white dark:bg-zinc-950/50">
            <table class="w-full">
                <thead class="border-b border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5">
                    <tr>
                        <th class="w-20 px-4 py-3 text-center text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            {{ t('pricing.image') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            {{ t('pricing.product') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            SKU
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            {{ t('pricing.price') }} ({{ currency }})
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            {{ t('pricing.minimumPrice') }}
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            {{ t('pricing.active') }}
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                            {{ t('pricing.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-white/10 text-zinc-900 dark:text-white">
                    <tr v-for="product in customProducts" :key="product.id"
                        class="transition-colors hover:bg-zinc-50/50 dark:hover:bg-white/5"
                        :class="{
                            'bg-yellow-50/50 dark:bg-yellow-950/10': isChanged(product.id),
                            'opacity-60': !(editedActive[product.id] ?? product.active),
                        }">
                        <!-- Image -->
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center">
                                <div class="relative flex h-12 w-12 items-center justify-center overflow-hidden rounded border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5">
                                    <img v-if="product.image_url && !imageLoadErrors[product.id]"
                                        :src="product.image_url"
                                        :alt="product.name"
                                        class="h-full w-full object-cover"
                                        @error="imageLoadErrors[product.id] = true" />
                                    <ImageIcon v-else class="h-6 w-6 text-zinc-400 dark:text-zinc-500" />
                                </div>
                            </div>
                        </td>

                        <!-- Name -->
                        <td class="px-4 py-3">
                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-900 dark:text-white">
                                    {{ product.name }}
                                </span>
                                <span v-if="product.uom" class="text-xs text-zinc-500 dark:text-zinc-400">
                                    {{ product.uom.name }}
                                </span>
                            </div>
                        </td>

                        <!-- SKU -->
                        <td class="px-4 py-3">
                            <span class="font-mono text-sm text-zinc-700 dark:text-zinc-300">
                                {{ product.sku }}
                            </span>
                        </td>

                        <!-- Price -->
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <Input
                                    :model-value="editedPrices[product.id] ?? product.unit_price"
                                    @input="(e: Event) => handlePriceChange(product.id, e)"
                                    type="number" step="0.01" min="0"
                                    class="h-8 w-32 text-sm bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 dark:focus:border-purple-500 focus:ring-purple-500/20"
                                    :class="{ 'border-yellow-500': isChanged(product.id) }" />
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ currency }}</span>
                            </div>
                        </td>

                        <!-- Minimum Price -->
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <Input v-if="canEditMinimumPrice"
                                    :model-value="editedMinPrices[product.id] ?? product.minimum_price ?? ''"
                                    @input="(e: Event) => handleMinPriceChange(product.id, e)"
                                    type="number" step="0.01" min="0"
                                    class="h-8 w-32 text-sm bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 dark:focus:border-purple-500 focus:ring-purple-500/20"
                                    :class="{ 'border-yellow-500': isChanged(product.id) }" />
                                <span v-else class="text-sm text-zinc-700 dark:text-zinc-300">
                                    {{ product.minimum_price ?? '—' }}
                                </span>
                            </div>
                        </td>

                        <!-- Active -->
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center">
                                <div class="flex items-center gap-2 rounded-lg border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 px-3 py-1.5 backdrop-blur-sm">
                                    <Checkbox
                                        :model-value="editedActive[product.id] ?? product.active"
                                        @update:model-value="(v) => handleActiveChange(product.id, v)"
                                        :id="`cp-active-${product.id}`"
                                        class="border-zinc-300 dark:border-white/20 data-[state=checked]:bg-purple-600 data-[state=checked]:border-purple-600" />
                                    <label :for="`cp-active-${product.id}`" class="cursor-pointer text-xs font-medium" :class="(editedActive[product.id] ?? product.active)
                                        ? 'text-zinc-900 dark:text-white'
                                        : 'text-zinc-500 dark:text-zinc-400'">
                                        {{ (editedActive[product.id] ?? product.active) ? t('pricing.active') : t('pricing.inactive') }}
                                    </label>
                                </div>
                            </div>
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <Button v-if="isChanged(product.id)" size="sm" variant="default"
                                    @click="saveProduct(product)" :disabled="isSaving(product.id)"
                                    class="h-8 text-xs bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90">
                                    {{ isSaving(product.id) ? t('pricing.saving') : t('common.save') }}
                                </Button>
                                <Button v-if="isChanged(product.id)" size="sm" variant="ghost"
                                    @click="cancelEdit(product.id)"
                                    class="h-8 text-xs hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-600 dark:text-zinc-400">
                                    {{ t('common.cancel') }}
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
