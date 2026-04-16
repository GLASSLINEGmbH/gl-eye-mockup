<script setup lang="ts">
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select'
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { Label } from '@/shared/components/ui/label'
import { Input } from '@/shared/components/ui/input'

interface PersonalInfo {
    firstName: string
    lastName: string
    email: string
    position: string | null
    locale: string
}

interface Props {
    modelValue: PersonalInfo
    availableLocales: string[]
    errors?: Record<string, string>
}

const props = defineProps<Props>()
const emit = defineEmits<{
    'update:modelValue': [value: PersonalInfo]
}>()

const { t } = useI18n()

const localValue = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
})

const updateField = (field: keyof PersonalInfo, value: string | null) => {
    emit('update:modelValue', {
        ...props.modelValue,
        [field]: value,
    })
}
</script>

<template>
    <Card
        class="group mt-0 overflow-hidden border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm transition-all hover:border-purple-500/30 dark:hover:border-purple-500/30 hover:shadow-lg">
        <CardHeader
            class="!items-center border-b border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5 pt-4 pb-4">
            <CardTitle class="flex items-center gap-3">
                <Badge variant="outline"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border-purple-500/40 bg-purple-100 dark:bg-purple-500/10 font-semibold text-purple-600 dark:text-purple-400 transition-all group-hover:scale-110">
                    1
                </Badge>
                <div>
                    <span class="text-lg leading-none font-bold text-zinc-900 dark:text-white">{{
                        t('accounts.personalInformation')
                    }}</span>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.personalInformationDescription') }}
                    </p>
                </div>
            </CardTitle>
        </CardHeader>
        <CardContent class="space-y-4 pt-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <Label class="text-zinc-900 dark:text-white">{{ t('accounts.firstName') }} *</Label>
                    <Input :model-value="localValue.firstName" autocomplete="given-name" placeholder="Max"
                        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 focus:ring-purple-500/20 text-zinc-900 dark:text-white placeholder:text-zinc-400"
                        @update:model-value="(val) => updateField('firstName', val as string)" />
                    <p v-if="errors?.firstName" class="mt-1 text-sm font-medium text-red-500">
                        {{ errors.firstName }}
                    </p>
                </div>

                <div>
                    <Label class="text-zinc-900 dark:text-white">{{ t('accounts.lastName') }} *</Label>
                    <Input :model-value="localValue.lastName" autocomplete="family-name" placeholder="Mustermann"
                        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 focus:ring-purple-500/20 text-zinc-900 dark:text-white placeholder:text-zinc-400"
                        @update:model-value="(val) => updateField('lastName', val as string)" />
                    <p v-if="errors?.lastName" class="mt-1 text-sm font-medium text-red-500">
                        {{ errors.lastName }}
                    </p>
                </div>
            </div>

            <div>
                <Label class="text-zinc-900 dark:text-white">{{ t('auth.email') }} *</Label>
                <Input :model-value="localValue.email" type="email" autocomplete="email" placeholder="team@example.com"
                    class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 focus:ring-purple-500/20 text-zinc-900 dark:text-white placeholder:text-zinc-400"
                    @update:model-value="(val) => updateField('email', val as string)" />
                <p v-if="errors?.email" class="mt-1 text-sm font-medium text-red-500">
                    {{ errors.email }}
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <Label class="text-zinc-900 dark:text-white">{{ t('accounts.positionOptional') }}</Label>
                    <Input :model-value="localValue.position ?? ''" placeholder="z. B. Vertriebsleitung"
                        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 focus:border-purple-500 focus:ring-purple-500/20 text-zinc-900 dark:text-white placeholder:text-zinc-400"
                        @update:model-value="(val) => updateField('position', (val && String(val)) || null)" />
                    <p v-if="errors?.position" class="mt-1 text-sm font-medium text-red-500">
                        {{ errors.position }}
                    </p>
                </div>

                <div>
                    <Label class="text-zinc-900 dark:text-white">{{ t('accounts.locale') }}</Label>
                    <Select :model-value="localValue.locale" @update:model-value="(val) => updateField('locale', val as string)">
                        <SelectTrigger class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white">
                            <SelectValue :placeholder="t('accounts.selectLocale')" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="locale in availableLocales" :key="locale" :value="locale">
                                {{ t('common.locales.' + locale) }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <p v-if="errors?.locale" class="mt-1 text-sm font-medium text-red-500">
                        {{ errors.locale }}
                    </p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

