<script setup lang="ts">
import { useI18n } from 'vue-i18n'
import PriceTableRow from './PriceTableRow.vue'
import type { Price } from '@/Pricing/Types'

interface Props {
    prices: Price[]
    currency: string
    editedPrices: Record<number, number>
    editedMinPrices: Record<number, number>
    editedActive: Record<number, boolean>
    savingProducts: Set<number>
    isChanged: (id: number) => boolean
    isSaving: (id: number) => boolean
    canEditMinimumPrice: boolean
}

interface Emits {
    (e: 'update:price', id: number, value: number | null): void
    (e: 'update:minPrice', id: number, value: number | null): void
    (e: 'update:active', id: number, value: boolean): void
    (e: 'save', price: Price): void
    (e: 'cancel', id: number): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()
const { t } = useI18n()

const getEditedAmount = (priceId: number): number | null => {
    return props.editedPrices[priceId] ?? null
}

const getEditedMinPrice = (priceId: number): number | null => {
    return props.editedMinPrices[priceId] ?? null
}

const getEditedActive = (priceId: number): boolean | null => {
    return props.editedActive[priceId] ?? null
}
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="border-b border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5">
                <tr>
                    <th
                        class="w-20 px-4 py-3 text-center text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.image') }}
                    </th>
                    <th
                        class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.product') }}
                    </th>
                    <th
                        class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.variant') }}
                    </th>
                    <th
                        class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.price') }} ({{ currency }})
                    </th>
                    <th
                        class="px-4 py-3 text-left text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.minimumPrice') }}
                    </th>
                    <th
                        class="px-4 py-3 text-center text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.active') }}
                    </th>
                    <th
                        class="px-4 py-3 text-center text-xs font-bold tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        {{ t('pricing.actions') }}
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-white/10 text-zinc-900 dark:text-white">
                <PriceTableRow v-for="price in prices" :key="price.id" :price="price" :currency="currency"
                    :is-changed="isChanged(price.id)" :is-saving="isSaving(price.id)"
                    :edited-amount="getEditedAmount(price.id)" :edited-min-price="getEditedMinPrice(price.id)"
                    :edited-active="getEditedActive(price.id)"
                    :can-edit-minimum-price="canEditMinimumPrice"
                    @update:amount="(value) => emit('update:price', price.id, value)"
                    @update:min-price="(value) => emit('update:minPrice', price.id, value)"
                    @update:active="(value) => emit('update:active', price.id, value)" @save="emit('save', price)"
                    @cancel="emit('cancel', price.id)" />
                <tr v-if="prices.length === 0">
                    <td colspan="7" class="px-6 py-12 text-center text-muted-foreground">
                        <div class="flex flex-col items-center gap-2">
                            <p class="text-sm">
                                {{ t('pricing.noProductsInCategory') }}
                            </p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
