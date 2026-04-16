<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { Badge } from '@/shared/components/ui/badge'
import { Button } from '@/shared/components/ui/button'
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/shared/components/ui/card'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/layouts/AppLayout.vue'
import type { PriceList } from '@/Pricing/Types'

interface Props {
    priceLists: PriceList[]
}

const props = defineProps<Props>()
const { t } = useI18n()
</script>

<template>

    <Head :title="t('pricing.title')" />

    <AppLayout>
        <div class="py-12">
            <div class="mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold tracking-tight text-foreground">
                        {{ t('pricing.management') }}
                    </h1>
                    <p class="mt-2 text-sm text-muted-foreground">
                        {{ t('pricing.manageDescription') }}
                    </p>
                </div>

                <!-- Price List Cards Grid -->
                <div class="grid gap-6" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr));">
                    <Card v-for="list in priceLists" :key="list.id"
                        class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm transition-colors hover:border-purple-500/30 dark:hover:border-purple-500/30 hover:shadow-lg hover:shadow-purple-500/10">
                        <CardHeader class="pb-3">
                            <div class="flex items-start justify-between">
                                <CardTitle class="text-xl font-bold text-zinc-900 dark:text-white">
                                    {{ list.workspace.country_name }}
                                </CardTitle>
                                <Badge variant="outline"
                                    class="font-mono text-xs border-zinc-200 dark:border-white/10 text-zinc-500 dark:text-zinc-400">
                                    {{ list.workspace.country_code }}
                                </Badge>
                            </div>
                        </CardHeader>

                        <CardContent class="space-y-4">
                            <!-- Price List Info -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-zinc-500 dark:text-zinc-400">
                                        {{ t('pricing.priceList') }}
                                    </span>
                                    <span class="font-medium text-zinc-900 dark:text-white">
                                        {{ list.name }}
                                    </span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-zinc-500 dark:text-zinc-400">
                                        {{ t('pricing.currency') }}
                                    </span>
                                    <span class="font-mono font-medium text-zinc-900 dark:text-white">
                                        {{ list.currency }}
                                    </span>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="grid grid-cols-2 gap-4 border-t border-zinc-200/50 dark:border-white/5 pt-4">
                                <div class="text-center">
                                    <div class="mb-1 text-xs tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                                        {{ t('pricing.products') }}
                                    </div>
                                    <div class="text-2xl font-bold text-zinc-900 dark:text-white">
                                        {{ list.prices_count || 0 }}
                                    </div>
                                </div>

                                <div class="text-center">
                                    <div class="mb-1 text-xs tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                                        {{ t('pricing.status') }}
                                    </div>
                                    <Badge :variant="list.active ? 'default' : 'outline'
                                        " class="text-xs">
                                        {{
                                            list.active
                                                ? t('pricing.active')
                                                : t('pricing.inactive')
                                        }}
                                    </Badge>
                                </div>
                            </div>
                        </CardContent>

                        <CardFooter class="flex gap-3 pt-4">
                            <Link :href="`/pricing/${list.id}/edit`" class="flex-1">
                                <Button variant="outline"
                                    class="w-full bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 text-zinc-700 dark:text-zinc-300">
                                    {{ t('pricing.settings') }}
                                </Button>
                            </Link>
                            <Link :href="`/pricing/${list.id}`" class="flex-1">
                                <Button variant="default"
                                    class="w-full bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90">
                                    {{ t('pricing.viewPrices') }}
                                </Button>
                            </Link>
                        </CardFooter>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

