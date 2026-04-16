<script setup lang="ts">
import { Card, CardContent } from '@/shared/components/ui/card'
import { TrendingUp } from 'lucide-vue-next'
import type { Component, FunctionalComponent } from 'vue'

export interface StatsCard {
    label: string
    value: string | number
    helper?: string
    icon?: FunctionalComponent
    showIcon?: boolean
    clickable?: boolean
    onClick?: () => void
}

defineProps<{
    cards: StatsCard[]
}>()
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <Card v-for="(card, index) in cards" :key="card.label"
            class="group relative overflow-hidden border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl transition-all duration-300 hover:scale-105 hover:border-purple-500/30 dark:hover:border-purple-500/30 hover:shadow-xl hover:shadow-purple-500/10"
            :class="card.clickable ? 'cursor-pointer' : ''" :style="{ animationDelay: `${index * 50}ms` }" @click="
                card.clickable && card.onClick ? card.onClick() : undefined
                ">
            <div
                class="absolute top-0 right-0 h-32 w-32 translate-x-8 -translate-y-8 rounded-full bg-purple-500/5 transition-all duration-500 group-hover:scale-150 group-hover:bg-purple-500/10">
            </div>
            <CardContent class="relative pt-6">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                            {{ card.label }}
                        </p>
                        <div v-if="card.icon"
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 text-purple-500 dark:text-purple-400 opacity-0 transition-all duration-300 group-hover:opacity-100">
                            <component :is="card.icon" class="h-4 w-4" />
                        </div>
                        <div v-else
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-100 dark:bg-white/5 text-purple-500 dark:text-purple-400 opacity-0 transition-all duration-300 group-hover:opacity-100">
                            <TrendingUp class="h-4 w-4" />
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <component v-if="card.showIcon && card.icon" :is="card.icon"
                            class="h-5 w-5 text-zinc-500 dark:text-zinc-400 transition-colors group-hover:text-purple-500" />
                        <p class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">
                            {{ card.value }}
                        </p>
                    </div>
                    <p v-if="card.helper" class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ card.helper }}
                    </p>
                </div>
            </CardContent>
        </Card>
    </div>
</template>

