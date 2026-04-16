<script setup lang="ts">
import { ScrollArea } from '@/shared/components/ui/scroll-area'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/components/ui/card'
import { useI18n } from 'vue-i18n'

interface System {
    id: number
    name: string
    code?: string
}

interface Props {
    systems: System[]
    selectedSystemId: number | null
}

interface Emits {
    (e: 'select', systemId: number): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()
const { t } = useI18n()

const handleSelect = (systemId: number) => {
    emit('select', systemId)
}
</script>

<template>
    <Card
        class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader>
            <CardTitle class="text-lg text-zinc-900 dark:text-white">{{ t('pricing.systems') }}</CardTitle>
            <CardDescription class="text-zinc-500 dark:text-zinc-400">{{ t('pricing.selectSystem') }}</CardDescription>
        </CardHeader>
        <CardContent class="p-0">
            <ScrollArea class="h-[300px]">
                <div class="space-y-2 p-4">
                    <div v-for="system in systems" :key="system.id"
                        class="cursor-pointer rounded-lg border p-3 transition-all duration-200" :class="selectedSystemId === system.id
                            ? 'border-purple-500 bg-purple-500/10 dark:bg-purple-500/20 shadow-sm'
                            : 'border-zinc-200 dark:border-white/10 hover:border-purple-500/50 hover:bg-zinc-50/50 dark:hover:bg-white/5'
                            " @click="handleSelect(system.id)">
                        <div class="font-medium text-zinc-900 dark:text-white">
                            {{ system.name }}
                        </div>
                        <div v-if="system.code" class="text-xs text-zinc-500 dark:text-zinc-400">
                            {{ system.code }}
                        </div>
                    </div>
                    <div v-if="systems.length === 0" class="py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                        {{ t('pricing.noSystemsAvailable') }}
                    </div>
                </div>
            </ScrollArea>
        </CardContent>
    </Card>
</template>

