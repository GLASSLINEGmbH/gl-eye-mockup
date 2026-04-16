<script setup lang="ts">
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Card, CardHeader, CardTitle, CardContent } from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { Label } from '@/shared/components/ui/label'
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select'

interface Props {
    modelValue: number
    expiryOptions: number[]
    errors?: Record<string, string>
}

const props = defineProps<Props>()
const emit = defineEmits<{
    'update:modelValue': [value: number]
}>()

const { t } = useI18n()

const localValue = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
})

const validityDisplay = computed(() => {
    if (!props.modelValue) return ''
    return `${props.modelValue} ${t('accounts.days')}`
})
</script>

<template>
    <Card
        class="group mt-0 overflow-hidden border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm transition-all hover:border-purple-500/30 dark:hover:border-purple-500/30 hover:shadow-lg">
        <CardHeader
            class="!items-center border-b border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5 pt-4 pb-4">
            <CardTitle class="flex items-center gap-3">
                <Badge variant="outline"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border-purple-500/40 bg-purple-100 dark:bg-purple-500/10 font-semibold text-purple-600 dark:text-purple-400 transition-all group-hover:scale-110">
                    3
                </Badge>
                <div>
                    <span class="text-lg leading-none font-bold text-zinc-900 dark:text-white">{{
                        t('accounts.validity') }}</span>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.validityDescription') }}
                    </p>
                </div>
            </CardTitle>
        </CardHeader>
        <CardContent class="pt-6">
            <div>
                <Label class="text-zinc-900 dark:text-white">{{ t('accounts.validity') }} *</Label>
                <Select :model-value="localValue ? String(localValue) : undefined" @update:model-value="(value) => {
                    if (value !== undefined && value !== '') {
                        localValue = Number(value)
                    }
                }">
                    <SelectTrigger
                        class="w-full bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:ring-purple-500/20 text-zinc-900 dark:text-white">
                        <SelectValue :placeholder="validityDisplay || t('accounts.selectValidity')">
                            {{ validityDisplay }}
                        </SelectValue>
                    </SelectTrigger>
                    <SelectContent
                        class="bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border-zinc-200 dark:border-white/10">
                        <SelectGroup>
                            <SelectItem v-for="option in expiryOptions" :key="option" :value="String(option)"
                                class="focus:bg-zinc-100 dark:focus:bg-zinc-800 text-zinc-900 dark:text-white">
                                {{ option }} {{ t('accounts.days') }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>
                <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ t('accounts.validityExpirationDescription') }}
                </p>
                <p v-if="errors?.expiresInDays" class="mt-1 text-sm font-medium text-red-500">
                    {{ errors.expiresInDays }}
                </p>
            </div>
        </CardContent>
    </Card>
</template>

