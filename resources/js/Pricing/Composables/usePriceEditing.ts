import { ref, computed, type Ref } from 'vue'
import type { Price } from '@/Pricing/Types'

export function usePriceEditing(prices: Ref<Price[]>) {
    const editedPrices = ref<Record<number, number>>({})
    const editedMinPrices = ref<Record<number, number>>({})
    const editedActive = ref<Record<number, boolean>>({})
    const savingProducts = ref<Set<number>>(new Set())

    const getEditedPrice = (priceId: number): number | null => {
        return editedPrices.value[priceId] ?? null
    }

    const setEditedPrice = (priceId: number, value: string | number | null): void => {
        if (value === null || value === '') {
            delete editedPrices.value[priceId]
            return
        }
        const numValue = typeof value === 'string' ? parseFloat(value) : value
        if (!isNaN(numValue)) {
            editedPrices.value[priceId] = numValue
        }
    }

    const getEditedMinPrice = (priceId: number): number | null => {
        return editedMinPrices.value[priceId] ?? null
    }

    const setEditedMinPrice = (priceId: number, value: string | number | null): void => {
        if (value === null || value === '') {
            delete editedMinPrices.value[priceId]
            return
        }
        const numValue = typeof value === 'string' ? parseFloat(value) : value
        if (!isNaN(numValue)) {
            editedMinPrices.value[priceId] = numValue
        }
    }

    const getEditedActive = (priceId: number): boolean | null => {
        return editedActive.value[priceId] ?? null
    }

    const setEditedActive = (priceId: number, value: boolean): void => {
        editedActive.value[priceId] = value
    }

    const isPriceChanged = (priceId: number): boolean => {
        const price = prices.value.find((p) => p.id === priceId)
        if (!price) return false
        const editedPrice = editedPrices.value[priceId]
        if (editedPrice === undefined) return false
        return Math.abs(editedPrice - parseFloat(price.amount)) > 0.01
    }

    const isMinPriceChanged = (priceId: number): boolean => {
        const price = prices.value.find((p) => p.id === priceId)
        if (!price) return false
        const editedMinPrice = editedMinPrices.value[priceId]
        if (editedMinPrice === undefined) return false
        const currentMinPrice = price.minimum_price ? parseFloat(price.minimum_price) : 0
        return Math.abs(editedMinPrice - currentMinPrice) > 0.01
    }

    const isActiveChanged = (priceId: number): boolean => {
        const price = prices.value.find((p) => p.id === priceId)
        if (!price) return false
        const edited = editedActive.value[priceId]
        if (edited === undefined) return false
        return edited !== price.active
    }

    const isProductChanged = (priceId: number): boolean => {
        return isPriceChanged(priceId) || isMinPriceChanged(priceId) || isActiveChanged(priceId)
    }

    const isSaving = (priceId: number): boolean => {
        return savingProducts.value.has(priceId)
    }

    const resetProduct = (priceId: number): void => {
        delete editedPrices.value[priceId]
        delete editedMinPrices.value[priceId]
        delete editedActive.value[priceId]
    }

    const startSaving = (priceId: number): void => {
        savingProducts.value.add(priceId)
    }

    const stopSaving = (priceId: number): void => {
        savingProducts.value.delete(priceId)
    }

    return {
        editedPrices,
        editedMinPrices,
        editedActive,
        savingProducts,
        getEditedPrice,
        setEditedPrice,
        getEditedMinPrice,
        setEditedMinPrice,
        getEditedActive,
        setEditedActive,
        isPriceChanged,
        isMinPriceChanged,
        isActiveChanged,
        isProductChanged,
        isSaving,
        resetProduct,
        startSaving,
        stopSaving,
    }
}
