<script setup lang="ts">
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Card, CardHeader, CardTitle, CardContent } from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { Separator } from '@/shared/components/ui/separator'
import { formatDate } from '@/shared/lib/formatters'
import { UserPlus2 } from 'lucide-vue-next'

interface Department {
    id: number
    name: string
    code: string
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

interface FormData {
    firstName: string
    lastName: string
    email: string
    position: string | null
    departmentId?: number | null
    roles: string[]
    workspaceIds: number[]
    expiresInDays: number
    accessToLeads?: boolean
    territoryIds?: number[]
}

interface Props {
    // We can use the InviteFormData type, but need to ensure structure matches
    // Since useInviteForm exports InviteFormData, we should use it here.
    // However, Invite.vue passes `values` which matches.
    formData: FormData 
    availableWorkspaces: Workspace[]
    availableDepartments: Department[]
}

const props = defineProps<Props>()
const { t } = useI18n()

const nameSummary = computed(() => {
    const parts = [props.formData.firstName, props.formData.lastName].filter(Boolean)
    return parts.length > 0 ? parts.join(' ') : null
})

const emailSummary = computed(() => props.formData.email || null)

const positionSummary = computed(() => props.formData.position || null)

const hasPersonalInfoSummary = computed(() => {
    return !!(nameSummary.value || emailSummary.value || positionSummary.value)
})



const allRoles = computed(() => props.formData.roles)

const selectedWorkspacesDetailed = computed(() => {
    return props.formData.workspaceIds
        .map((id) => props.availableWorkspaces.find((w) => w.id === id))
        .filter(Boolean) as Workspace[]
})

const validityLabel = computed(() => {
    if (!props.formData.expiresInDays) {
        return t('accounts.notSelected')
    }
    const days = props.formData.expiresInDays
    const expiryDate = new Date()
    expiryDate.setDate(expiryDate.getDate() + days)
    return formatDate(expiryDate)
})

const formatRole = (role: string) => {
    return role
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ')
}
</script>

<template>
    <Card
        class="group sticky top-6 mt-0 overflow-hidden border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm transition-all hover:border-purple-500/30 dark:hover:border-purple-500/30 hover:shadow-lg">
        <CardHeader
            class="!items-center border-b border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5 pt-4 pb-4">
            <CardTitle class="flex items-center gap-3">
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-purple-100 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 transition-all group-hover:scale-110">
                    <UserPlus2 class="h-4 w-4" />
                </div>
                <span class="text-lg leading-none font-bold text-zinc-900 dark:text-white">{{ t('accounts.summary')
                    }}</span>
            </CardTitle>
        </CardHeader>
        <CardContent class="space-y-3 pt-6">
            <ul class="space-y-3 text-sm">
                <li v-if="nameSummary" class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.nameLabel')
                    }}</span>
                    <span class="text-zinc-900 dark:text-white">{{ nameSummary }}</span>
                </li>
                <li v-if="emailSummary" class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.emailLabel')
                    }}</span>
                    <span class="break-all text-zinc-900 dark:text-white">{{ emailSummary }}</span>
                </li>
                <li v-if="positionSummary" class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.positionLabel')
                    }}</span>
                    <span class="text-zinc-900 dark:text-white">{{ positionSummary }}</span>
                </li>
                <Separator v-if="hasPersonalInfoSummary" class="bg-zinc-200 dark:bg-white/10" />

                <li class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.rolesLabel')
                    }}</span>
                    <div class="flex flex-wrap gap-1.5">
                        <Badge v-if="allRoles.length === 0" variant="outline"
                            class="border-dashed text-xs text-zinc-400 dark:text-zinc-500 border-zinc-300 dark:border-zinc-700">
                            {{ t('accounts.noRoles') }}
                        </Badge>
                        <Badge v-for="role in allRoles" :key="role" variant="secondary"
                            class="bg-purple-100 dark:bg-purple-500/10 text-purple-700 dark:text-purple-400">
                            {{ formatRole(role) }}
                        </Badge>
                    </div>
                </li>
                <!-- Validity -->
                <li class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.validUntilLabel')
                    }}</span>
                    <span class="text-zinc-900 dark:text-white">{{ validityLabel }}</span>
                </li>
                <!-- Leads Access -->
                <li v-if="formData.territoryIds?.length" class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{ t('accounts.leadsAccess') }}</span>
                    <div class="flex-1">
                        <p class="text-sm text-zinc-900 dark:text-white">
                            {{ formData.territoryIds.length }} {{ t('accounts.territoriesAssigned') }}
                        </p>
                    </div>
                </li>
                <li class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.workspacesLabel')
                    }}</span>
                    <div class="flex-1 space-y-1.5">
                        <div v-if="selectedWorkspacesDetailed.length === 0"
                            class="rounded-lg border border-dashed border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5 px-3 py-2 text-xs text-zinc-500 dark:text-zinc-400">
                            {{ t('accounts.noWorkspacesSelected') }}
                        </div>
                        <div v-else v-for="workspace in selectedWorkspacesDetailed" :key="workspace.id"
                            class="flex items-center justify-between rounded-lg border border-zinc-200 dark:border-white/10 bg-white/50 dark:bg-zinc-900/50 px-3 py-2 backdrop-blur-sm">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-zinc-900 dark:text-white">{{ workspace.name
                                    }}</span>
                                <span class="text-[0.65rem] tracking-wide text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ workspace.country.iso2 }} • {{ workspace.code }}
                                </span>
                            </div>
                            <Badge variant="outline"
                                class="rounded-full text-[0.65rem] border-zinc-200 dark:border-white/10 text-zinc-600 dark:text-zinc-300">
                                {{ workspace.country.name }}
                            </Badge>
                        </div>
                    </div>
                </li>
                <li class="flex items-start gap-2">
                    <span class="min-w-[88px] font-medium text-zinc-500 dark:text-zinc-400">{{
                        t('accounts.validUntilLabel')
                    }}</span>
                    <span class="text-zinc-900 dark:text-white">{{ validityLabel }}</span>
                </li>
            </ul>
        </CardContent>
    </Card>
</template>
