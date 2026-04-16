<script setup lang="ts">
import { ScrollArea } from '@/shared/components/ui/scroll-area'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { useI18n } from 'vue-i18n'

interface Category {
    id: number
    name: string
    system_id: number
    products_count: number
}

interface Props {
    categories: Category[]
    selectedCategoryId: number | null
    selectedSystemId: number | null
}

interface Emits {
    (e: 'select', categoryId: number): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()
const { t } = useI18n()

const handleSelect = (categoryId: number) => {
    emit('select', categoryId)
}
</script>

<template>
    <Card
        class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader>
            <CardTitle class="text-lg">{{ t('pricing.productCategories') }}</CardTitle>
            <CardDescription v-if="selectedSystemId">
                {{ t('pricing.selectCategory') }}
            </CardDescription>
            <CardDescription v-else>
                {{ t('pricing.selectSystemFirst') }}
            </CardDescription>
        </CardHeader>
        <CardContent class="p-0">
            <ScrollArea class="h-[300px]">
                <div class="p-4">
                    <div v-if="!selectedSystemId" class="py-8 text-center text-sm text-muted-foreground">
                        {{ t('pricing.noSystemSelected') }}
                    </div>
                    <div v-else class="grid gap-2 md:grid-cols-2">
                        <Card v-for="category in categories" :key="category.id"
                            class="cursor-pointer border transition-all duration-200" :class="selectedCategoryId === category.id
                                ? 'border-purple-500 bg-purple-500/10 dark:bg-purple-500/20 shadow-sm'
                                : 'border-zinc-200 dark:border-white/10 hover:border-purple-500/50 hover:bg-zinc-50/50 dark:hover:bg-white/5'
                                " @click="handleSelect(category.id)">
                            <CardContent class="p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-zinc-900 dark:text-white">
                                        {{ category.name }}
                                    </span>
                                    <Badge variant="outline"
                                        class="text-xs border-zinc-200 dark:border-white/10 text-zinc-500 dark:text-zinc-400">
                                        {{ category.products_count }}
                                    </Badge>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                    <div v-if="selectedSystemId && categories.length === 0"
                        class="py-8 text-center text-sm text-muted-foreground">
                        {{ t('pricing.noCategoriesAvailable') }}
                    </div>
                </div>
            </ScrollArea>
        </CardContent>
    </Card>
</template>

