<script setup lang="ts">
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog'
import { Badge } from '@/shared/components/ui/badge'
import { MailOpenIcon } from 'lucide-vue-next'
import type { Invitation } from '../Types'
import { formatDate } from '@/shared/lib/formatters'

const { t } = useI18n()

const props = defineProps<{
    open: boolean
    invitations: Invitation[]
    loading?: boolean
}>()

const emit = defineEmits<{
    'update:open': [value: boolean]
}>()

interface InvitationRow {
    id: number
    full_name: string
    email: string
    displayRoles: string[]
    workspaces: string[]
    departmentLabel: string
    expiresAt: string
    remainingLabel: string
    remainingClass: string
    statusLabel: string
    statusVariant: 'default' | 'secondary' | 'destructive' | 'outline'
}

const invitationRows = computed<InvitationRow[]>(() => {
    return props.invitations.map((invitation) => {
        const expiresAt = new Date(invitation.expires_at)
        const now = new Date()
        const diff = expiresAt.getTime() - now.getTime()
        const daysRemaining = Math.ceil(diff / (1000 * 60 * 60 * 24))

        let remainingLabel = ''
        let remainingClass = ''
        let statusLabel = t('common.pending')
        let statusVariant: 'default' | 'secondary' | 'destructive' | 'outline' = 'secondary'

        if (invitation.status === 'accepted') {
            statusLabel = t('accounts.accepted')
            statusVariant = 'default'
            remainingLabel = '-'
            remainingClass = 'text-muted-foreground'
        } else if (invitation.status === 'expired' || daysRemaining < 0) {
            remainingLabel = t('accounts.expired')
            remainingClass = 'text-destructive font-medium'
            statusLabel = t('accounts.expired')
            statusVariant = 'destructive'
        } else if (daysRemaining === 0) {
            remainingLabel = t('accounts.today')
            remainingClass = 'text-orange-600 font-medium'
        } else if (daysRemaining === 1) {
            remainingLabel = `1 ${t('accounts.day')}`
            remainingClass = 'text-orange-600 font-medium'
        } else if (daysRemaining <= 3) {
            remainingLabel = `${daysRemaining} ${t('accounts.days')}`
            remainingClass = 'text-orange-600 font-medium'
        } else {
            remainingLabel = `${daysRemaining} ${t('accounts.days')}`
            remainingClass = 'text-foreground'
        }

        return {
            id: invitation.id,
            full_name: invitation.full_name,
            email: invitation.email,
            displayRoles: invitation.roles.map((role) =>
                role.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase())
            ),
            workspaces: invitation.workspaces.map((w) => w.name),
            departmentLabel: invitation.department?.name || t('accounts.noDepartment'),
            expiresAt: formatDate(expiresAt),
            remainingLabel,
            remainingClass,
            statusLabel,
            statusVariant,
        }
    })
})
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent
            class="flex max-h-[95vh] w-auto !max-w-[98vw] flex-col gap-0 p-0 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-xl border border-zinc-200 dark:border-white/10 shadow-2xl">
            <DialogHeader
                class="shrink-0 border-b border-zinc-200 dark:border-white/10 bg-zinc-50/50 dark:bg-white/5 px-6 py-5">
                <DialogTitle class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-100 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400">
                        <MailOpenIcon class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-xl font-bold text-zinc-900 dark:text-white">
                            {{ t('accounts.openInvitationsTitle') }}
                        </div>
                        <div class="text-sm font-normal text-zinc-500 dark:text-zinc-400">
                            {{ t('accounts.openInvitationsDescription') }}
                        </div>
                    </div>
                </DialogTitle>
                <DialogDescription class="sr-only">
                    {{ t('accounts.openInvitationsDescription') }}
                </DialogDescription>
            </DialogHeader>

            <div v-if="loading" class="flex shrink-0 items-center justify-center py-24">
                <div class="flex flex-col items-center gap-3">
                    <div class="h-8 w-8 animate-spin rounded-full border-4 border-purple-500/30 border-t-purple-500">
                    </div>
                    <div class="text-sm text-zinc-500 dark:text-zinc-400">
                        {{ t('common.loading') }}...
                    </div>
                </div>
            </div>

            <div v-else-if="invitationRows.length === 0"
                class="flex shrink-0 flex-col items-center justify-center py-24">
                <MailOpenIcon class="mb-4 h-16 w-16 text-zinc-300 dark:text-zinc-700" />
                <p class="text-base text-zinc-500 dark:text-zinc-400">
                    {{ t('accounts.noOpenInvitations') }}
                </p>
            </div>

            <div v-else class="flex min-h-0 w-full flex-1 flex-col overflow-hidden">
                <div class="min-h-0 w-full flex-1 overflow-auto">
                    <table class="w-full min-w-max border-separate border-spacing-0">
                        <thead class="sticky top-0 z-10 bg-zinc-50/90 dark:bg-zinc-900/90 backdrop-blur-md">
                            <tr>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ t('accounts.contact') }}
                                </th>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{
                                        t('accounts.rolesLabel').replace(
                                            ':',
                                            ''
                                        )
                                    }}
                                </th>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ t('accounts.workspacesLabel') }}
                                </th>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ t('accounts.department') }}
                                </th>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ t('accounts.validUntil') }}
                                </th>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ t('accounts.remainingTime') }}
                                </th>
                                <th
                                    class="border-b border-zinc-200 dark:border-white/10 px-6 py-4 text-left text-xs font-bold tracking-wider text-zinc-500 dark:text-zinc-400 uppercase">
                                    {{ t('common.status') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-white/10">
                            <tr v-for="(invitation, index) in invitationRows" :key="invitation.id"
                                class="group relative transition-all duration-200 hover:bg-zinc-50/50 dark:hover:bg-white/5"
                                :class="{
                                    'bg-zinc-50/30 dark:bg-white/5': index % 2 === 0,
                                }" :style="{
                                    animationDelay: `${index * 20}ms`,
                                }">
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-zinc-900 dark:text-white">{{
                                            invitation.full_name
                                        }}</span>
                                        <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ invitation.email
                                            }}</span>
                                    </div>
                                </td>
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <Badge v-for="role in invitation.displayRoles" :key="role" variant="outline"
                                            class="bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border-zinc-200 dark:border-white/10">
                                            {{ role }}
                                        </Badge>
                                    </div>
                                </td>
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <Badge v-if="
                                            invitation.workspaces.length ===
                                            0
                                        " variant="outline"
                                            class="border-dashed text-xs text-zinc-400 dark:text-zinc-500 border-zinc-300 dark:border-zinc-700">
                                            {{
                                                t(
                                                    'accounts.noWorkspacesSelected'
                                                )
                                            }}
                                        </Badge>
                                        <Badge v-for="workspace in invitation.workspaces"
                                            :key="`${invitation.id}-${workspace}`" variant="outline"
                                            class="bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border-zinc-200 dark:border-white/10 text-xs">
                                            {{ workspace }}
                                        </Badge>
                                    </div>
                                </td>
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <Badge variant="secondary"
                                        class="bg-purple-100 dark:bg-purple-500/10 text-purple-700 dark:text-purple-400">
                                        {{ invitation.departmentLabel }}
                                    </Badge>
                                </td>
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <span class="text-sm text-zinc-900 dark:text-white">{{
                                        invitation.expiresAt
                                    }}</span>
                                </td>
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <span :class="invitation.remainingClass" class="text-sm">{{
                                        invitation.remainingLabel }}</span>
                                </td>
                                <td class="border-b border-zinc-200 dark:border-white/10 px-6 py-4">
                                    <Badge :variant="invitation.statusVariant">{{
                                        invitation.statusLabel
                                    }}</Badge>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
