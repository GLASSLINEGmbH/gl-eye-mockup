<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Badge } from '@/shared/components/ui/badge'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/components/ui/card'
import AppLayout from '@/layouts/AppLayout.vue'
import SystemSelector from '@/Pricing/Components/SystemSelector.vue'
import CategorySelector from '@/Pricing/Components/CategorySelector.vue'
import PriceTable from '@/Pricing/Components/PriceTable.vue'
import PricingPagination from '@/Pricing/Components/PricingPagination.vue'
import CustomProductsSection from '@/Pricing/Components/CustomProductsSection.vue'
import { usePriceEditing } from '@/Pricing/Composables/usePriceEditing'
import type { PriceListDetailData, Price } from '@/Pricing/Types'

interface System {
    id: number
    name: string
    code?: string
}

interface Category {
    id: number
    name: string
    system_id: number
    products_count: number
}

interface Props {
    priceList: PriceListDetailData
    systems?: System[]
    categories?: Category[]
    filters?: {
        system_id?: number
        category_id?: number
    }
    canEditMinimumPrice?: boolean
    additionalItemsSystemId?: number
}

const props = withDefaults(defineProps<Props>(), {
    systems: () => [],
    categories: () => [],
    filters: () => ({}),
    canEditMinimumPrice: false,
    additionalItemsSystemId: 13,
})

const { t } = useI18n()

// State
const selectedSystemId = ref<number | null>(props.filters?.system_id ?? null)
const selectedCategoryId = ref<number | null>(props.filters?.category_id ?? null)

// Price editing composable
const pricesRef = computed(() => props.priceList.prices)
const {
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
    isProductChanged,
    isSaving,
    resetProduct,
    startSaving,
    stopSaving,
} = usePriceEditing(pricesRef)

// Filtered categories based on selected system
const filteredCategories = computed(() => {
    if (!selectedSystemId.value || !props.categories) return []
    return props.categories.filter((cat) => cat.system_id === selectedSystemId.value)
})

// Whether "Additional Items" system is currently selected
const isAdditionalItemsSelected = computed(() =>
    selectedSystemId.value === props.additionalItemsSystemId
)

// Handlers
const selectSystem = (systemId: number) => {
    selectedSystemId.value = systemId
    selectedCategoryId.value = null

    // For Additional Items, auto-select the first category and load immediately
    if (systemId === props.additionalItemsSystemId) {
        const firstCat = filteredCategories.value[0]
        if (firstCat) {
            selectedCategoryId.value = firstCat.id
        }
        // Navigate to show custom products
        updateFilters(1)
    }
}

const selectCategory = (categoryId: number) => {
    selectedCategoryId.value = categoryId
    updateFilters(1) // Reset to page 1 when changing category
}

const updateFilters = (page: number = 1) => {
    router.get(
        `/pricing/${props.priceList.id}`,
        {
            system_id: selectedSystemId.value ?? undefined,
            category_id: selectedCategoryId.value ?? undefined,
            page: page > 1 ? page : undefined,
            per_page: 50,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    )
}

const goToPage = (page: number) => {
    updateFilters(page)
}

const savePrice = (price: Price) => {
    startSaving(price.id)

    const priceChanged = getEditedPrice(price.id) !== null
    const minPriceChanged = getEditedMinPrice(price.id) !== null
    const activeChanged = getEditedActive(price.id) !== null

    if (!priceChanged && !minPriceChanged && !activeChanged) {
        stopSaving(price.id)
        return
    }

    const payload: any = {}

    if (priceChanged) {
        payload.amount = getEditedPrice(price.id)
    }

    if (minPriceChanged) {
        payload.minimum_price = getEditedMinPrice(price.id)
    }

    if (activeChanged) {
        payload.active = getEditedActive(price.id)
    }

    router.patch(
        `/pricing/${props.priceList.id}/prices/${price.id}`,
        payload,
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                resetProduct(price.id)
                stopSaving(price.id)
            },
            onError: () => {
                stopSaving(price.id)
            },
        },
    )
}

const cancelEdit = (priceId: number) => {
    resetProduct(priceId)
}
</script>

<template>

    <Head :title="`${priceList.workspace.country_name} - ${t('pricing.title')}`" />

    <AppLayout>
        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
            <!-- Header -->
            <!-- Header -->
            <header class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-3">
                    <div
                        class="flex items-center gap-2 text-xs tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                        <Badge variant="outline"
                            class="rounded-full px-3 py-1 text-[0.65rem] border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400">
                            {{ t('pricing.price') }}
                        </Badge>
                        <span class="font-bold text-zinc-900 dark:text-white">
                            {{ priceList.workspace.name }}
                        </span>
                    </div>
                    <div class="space-y-2">
                        <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                            {{ t('pricing.pricelist') }}: {{ priceList.workspace.country_name }}
                        </h1>
                        <p class="max-w-2xl text-base text-zinc-500 dark:text-zinc-400">
                            {{ t('pricing.manageAvailabilitiesAndPrices') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <Badge variant="outline"
                        class="text-sm px-3 py-1.5 border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 text-zinc-700 dark:text-zinc-300 backdrop-blur-sm">
                        {{ priceList.currency }}
                    </Badge>
                    <Badge v-if="priceList.name" variant="secondary"
                        class="text-sm px-3 py-1.5 bg-purple-100 dark:bg-purple-500/10 text-purple-700 dark:text-purple-400 backdrop-blur-sm">
                        {{ priceList.name }}
                    </Badge>
                </div>
            </header>

            <!-- Systems and Categories Side by Side -->
            <div v-if="systems && systems.length > 0" class="grid gap-6 lg:grid-cols-2">
                <SystemSelector :systems="systems" :selected-system-id="selectedSystemId" @select="selectSystem" />

                <CategorySelector :categories="filteredCategories" :selected-category-id="selectedCategoryId"
                    :selected-system-id="selectedSystemId" @select="selectCategory" />
            </div>

            <!-- Products Table: shown when a catalog system category is selected -->
            <div v-if="(!systems || systems.length === 0 || selectedCategoryId) && !isAdditionalItemsSelected" class="space-y-6">
                <Card
                    class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
                    <CardHeader>
                        <CardTitle class="text-lg text-zinc-900 dark:text-white">{{ t('pricing.products') }}</CardTitle>
                        <CardDescription v-if="priceList.prices.length > 0" class="text-zinc-500 dark:text-zinc-400">
                            {{ t('pricing.showProducts') }} {{ priceList.prices.length }}
                            {{ t('pricing.products') }}
                        </CardDescription>
                        <CardDescription v-else class="text-zinc-500 dark:text-zinc-400">
                            {{ t('pricing.noProductsInCategory') }}
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="p-0">
                        <PriceTable :prices="priceList.prices" :currency="priceList.currency"
                            :edited-prices="editedPrices" :edited-min-prices="editedMinPrices"
                            :edited-active="editedActive"
                            :saving-products="savingProducts" :is-changed="isProductChanged" :is-saving="isSaving"
                            :can-edit-minimum-price="canEditMinimumPrice"
                            @update:price="setEditedPrice" @update:min-price="setEditedMinPrice"
                            @update:active="setEditedActive" @save="savePrice"
                            @cancel="cancelEdit" />

                        <!-- Pagination -->
                        <PricingPagination v-if="priceList.pagination" :current-page="priceList.pagination.current_page"
                            :total-pages="priceList.pagination.total_pages" :total="priceList.pagination.total"
                            @page-change="goToPage" />
                    </CardContent>
                </Card>
            </div>

            <!-- Custom Products Section: shown when Additional Items is selected -->
            <div v-if="isAdditionalItemsSelected && selectedCategoryId" class="space-y-6">
                <CustomProductsSection
                    :custom-products="priceList.customProducts ?? []"
                    :currency="priceList.currency"
                    :price-list-id="priceList.id"
                    :can-edit-minimum-price="canEditMinimumPrice" />
            </div>
        </div>
    </AppLayout>
</template>
