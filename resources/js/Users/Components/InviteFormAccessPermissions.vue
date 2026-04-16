<script setup lang="ts">
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Card, CardHeader, CardTitle, CardContent } from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { Button } from '@/shared/components/ui/button'
import { Label } from '@/shared/components/ui/label'
import { Popover, PopoverContent, PopoverTrigger } from '@/shared/components/ui/popover'
import {
    Command,
    CommandInput,
    CommandList,
    CommandEmpty,
    CommandGroup,
    CommandItem,
} from '@/shared/components/ui/command'
import { ChevronDown, Check, ShieldCheck, Globe2 } from 'lucide-vue-next'

interface Department {
    id: number
    name: string
    code: string
    roles?: string[]
    level?: number
}

interface Workspace {
    id: number
    name: string
    code: string
    country: {
        name: string
        iso2: string
    }
}

interface AccessPermissions {
    departmentId: number | null
    roles: string[]
    workspaceIds: number[]
}

interface Props {
    modelValue: AccessPermissions
    availableDepartments: Department[]
    availableRoles: string[]
    availableWorkspaces: Workspace[]
    errors?: Record<string, string>
}

const props = defineProps<Props>()
const emit = defineEmits<{
    'update:modelValue': [value: AccessPermissions]
}>()

const { t } = useI18n()

const rolePopoverOpen = ref(false)

const localValue = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
})

const updateField = <K extends keyof AccessPermissions>(field: K, value: AccessPermissions[K]) => {
    emit('update:modelValue', {
        ...props.modelValue,
        [field]: value,
    })
}

// Roles logic
const inheritedRoles = computed(() => {
    return [] as string[]
})

const availableCustomRoles = computed(() => {
    return props.availableRoles.filter((role) => !inheritedRoles.value.includes(role))
})

const isRoleSelected = (role: string) => {
    return props.modelValue.roles.includes(role) || inheritedRoles.value.includes(role)
}

const toggleRole = (role: string) => {
    // Can't toggle inherited roles
    if (inheritedRoles.value.includes(role)) return

    const current = [...props.modelValue.roles]
    const index = current.indexOf(role)

    if (index > -1) {
        current.splice(index, 1)
    } else {
        current.push(role)
    }

    updateField('roles', current)
}

const roleSummary = computed(() => {
    const totalSelected = [...inheritedRoles.value, ...props.modelValue.roles]
    if (totalSelected.length === 0) {
        return t('accounts.selectRoles')
    }
    if (totalSelected.length === 1) {
        return formatRole(totalSelected[0])
    }
    return `${totalSelected.length} ${t('accounts.rolesSelected')}`
})

// Workspaces logic
const isWorkspaceSelected = (workspaceId: number) => {
    return props.modelValue.workspaceIds.includes(workspaceId)
}

const toggleWorkspace = (workspaceId: number) => {
    const current = [...props.modelValue.workspaceIds]
    const index = current.indexOf(workspaceId)

    if (index > -1) {
        current.splice(index, 1)
    } else {
        current.push(workspaceId)
    }

    updateField('workspaceIds', current)
}

const selectedWorkspaces = computed(() => {
    return props.modelValue.workspaceIds
})

// Helpers
const formatRole = (role: string) => {
    return role
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ')
}

const departmentHierarchy = computed(() => {
    // If departments have level property, use it; otherwise flat list
    return props.availableDepartments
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
                    2
                </Badge>
                <div>
                    <span class="text-lg leading-none font-bold text-zinc-900 dark:text-white">{{
                        t('accounts.accessPermissions')
                        }}</span>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.accessPermissionsDescription') }}
                    </p>
                </div>
            </CardTitle>
        </CardHeader>
        <CardContent class="space-y-6 pt-6">
            <div class="space-y-6">
                <div class="grid gap-4 lg:grid-cols-2">
                    <!-- Roles Selector -->
                    <div class="space-y-3">
                        <Label class="text-zinc-900 dark:text-white">{{ t('accounts.roles') }}</Label>
                        <div v-if="inheritedRoles.length > 0"
                            class="space-y-2 rounded-lg border border-purple-200 dark:border-purple-500/20 bg-purple-50 dark:bg-purple-500/10 p-3">
                            <div
                                class="flex items-center gap-2 text-xs font-medium text-purple-700 dark:text-purple-400">
                                <ShieldCheck class="h-3 w-3" />
                                {{ t('accounts.inheritedRoles') }}
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                <Badge v-for="role in inheritedRoles" :key="role" variant="outline"
                                    class="border-purple-300 dark:border-purple-500/30 bg-purple-100 dark:bg-purple-500/20 text-xs text-purple-700 dark:text-purple-400">
                                    {{ formatRole(role) }}
                                </Badge>
                            </div>
                        </div>
                        <Popover v-model:open="rolePopoverOpen">
                            <PopoverTrigger as-child>
                                <Button variant="outline" type="button"
                                    class="w-full justify-between gap-2 border-zinc-200 dark:border-white/10 bg-white/50 dark:bg-zinc-900/50 text-zinc-900 dark:text-white hover:bg-zinc-100 dark:hover:bg-white/10">
                                    <span class="truncate text-left text-sm">
                                        {{ roleSummary }}
                                    </span>
                                    <ChevronDown class="h-4 w-4 shrink-0 text-zinc-500" />
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent
                                class="w-[320px] p-0 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border border-zinc-200 dark:border-white/10 shadow-xl"
                                align="start">
                                <Command>
                                    <CommandInput :placeholder="t('accounts.searchRoles')"
                                        class="border-b border-zinc-200 dark:border-white/10" />
                                    <CommandList>
                                        <CommandEmpty>{{ t('accounts.noRolesFound') }}</CommandEmpty>
                                        <CommandGroup>
                                            <CommandItem v-for="role in availableCustomRoles" :key="role" :value="role"
                                                :class="[
                                                    'flex items-center gap-2 rounded-md px-2 py-2 text-sm transition-colors data-[highlighted]:bg-purple-50 dark:data-[highlighted]:bg-purple-500/10',
                                                    isRoleSelected(role)
                                                        ? 'bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400'
                                                        : '',
                                                ]" @select.prevent="toggleRole(role)">
                                                <div class="flex h-4 w-4 items-center justify-center rounded border border-zinc-300 dark:border-white/20"
                                                    :class="isRoleSelected(role) ? 'border-purple-500 bg-purple-500 text-white' : ''
                                                        ">
                                                    <Check v-if="isRoleSelected(role)" class="h-3 w-3" />
                                                </div>
                                                <span class="text-sm text-zinc-900 dark:text-white">{{ formatRole(role)
                                                    }}</span>
                                                <Badge v-if="inheritedRoles.includes(role)" variant="outline"
                                                    class="ml-auto text-[0.65rem] border-zinc-200 dark:border-white/10 text-zinc-500">
                                                    {{ t('accounts.inherited') }}
                                                </Badge>
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            {{ t('accounts.additionalRolesDescription') }}
                        </p>
                        <p v-if="errors?.roles" class="text-sm font-medium text-red-500">
                            {{ errors.roles }}
                        </p>
                    </div>
                </div>

                <!-- Workspaces Selector -->
                <div class="space-y-3">
                    <Label class="flex items-center justify-between text-zinc-900 dark:text-white">
                        <span>{{ t('accounts.workspaces') }} *</span>
                        <Badge variant="outline"
                            class="rounded-full text-xs font-medium border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-400">
                            {{ selectedWorkspaces.length }} / {{ availableWorkspaces.length }}
                        </Badge>
                    </Label>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.selectWorkspacesDescription') }}
                    </p>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-3">
                        <button v-for="workspace in availableWorkspaces" :key="workspace.id" type="button"
                            class="group/workspace relative flex flex-col gap-2 overflow-hidden rounded-xl border border-zinc-200 dark:border-white/10 bg-white/50 dark:bg-zinc-900/50 p-4 text-left transition-all duration-300 hover:scale-[1.02] hover:border-purple-500/50 hover:bg-purple-50 dark:hover:bg-purple-900/10 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-500/40"
                            :class="isWorkspaceSelected(workspace.id)
                                ? 'border-purple-500 ring-1 ring-purple-500 bg-purple-50 dark:bg-purple-900/20 shadow-sm'
                                : ''
                                " @click="toggleWorkspace(workspace.id)">
                            <div
                                class="absolute top-0 right-0 h-20 w-20 translate-x-4 -translate-y-4 rounded-full bg-purple-500/5 blur-xl transition-all duration-500 group-hover/workspace:scale-150 group-hover/workspace:bg-purple-500/10">
                            </div>
                            <div class="relative flex items-start gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full border-2 transition-all group-hover/workspace:border-purple-500/60 group-hover/workspace:text-purple-600"
                                    :class="isWorkspaceSelected(workspace.id)
                                        ? 'border-purple-500 bg-purple-500/10 text-purple-600 dark:text-purple-400'
                                        : 'border-zinc-200 dark:border-white/20 text-zinc-400'
                                        ">
                                    <Check v-if="isWorkspaceSelected(workspace.id)" class="h-4 w-4" />
                                    <Globe2 v-else class="h-4 w-4" />
                                </div>
                                <div class="flex flex-1 flex-col">
                                    <span
                                        class="text-sm font-semibold transition-colors group-hover/workspace:text-purple-600 dark:group-hover/workspace:text-purple-400"
                                        :class="isWorkspaceSelected(workspace.id) ? 'text-purple-700 dark:text-purple-300' : 'text-zinc-900 dark:text-white'">{{
                                            workspace.name }}</span>
                                    <span
                                        class="text-xs font-medium tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                                        {{ workspace.code }}
                                    </span>
                                </div>
                            </div>
                            <div
                                class="relative flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
                                <span>{{ workspace.country.name }}</span>
                                <span>{{ workspace.country.iso2 }}</span>
                            </div>
                        </button>
                    </div>
                    <p v-if="errors?.workspaceIds" class="text-sm font-medium text-red-500">
                        {{ errors.workspaceIds }}
                    </p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>

