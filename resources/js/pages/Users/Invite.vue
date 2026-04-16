<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/shared/components/ui/button'
import { UserPlusIcon, MailOpenIcon, Users, UserCheck, UserX, ArrowRight } from 'lucide-vue-next'
import {
    UserStatsCards,
    OpenInvitationsDialog,
    InviteFormPersonalInfo,
    InviteFormAccessPermissions,
    InviteFormValidity,
    InviteFormSummary,
    InviteFormLeadsAccess,
} from '@/Users/Components'
import { useInviteForm } from '@/Users/Composables'
import type { User, Invitation, UserStats } from '@/Users/Types'
import type { StatsCard } from '@/Users/Components/UserStatsCards.vue'

const { t } = useI18n()

interface Department {
    id: number
    name: string
    code: string
    roles?: string[]
}

interface Workspace {
    id: number
    name: string
    code: string
    country_id: number
    country: {
        name: string
        iso2: string
    }
}

interface Props {
    availableRoles: string[]
    availableWorkspaces: Workspace[]
    availableDepartments: Department[]
    availableRegions: { id: number; name: string; country_id: number }[]
    availableCountries: { id: number; name: string; code: string }[]
    expiryOptions: number[]
    stats: UserStats
    invitations: Invitation[]
}

const props = defineProps<Props>()

// Form state management
const { values, errors, setFieldValue, submit, resetForm } = useInviteForm()

// Dialog state
const invitationsDialogOpen = ref(false)

// Breadcrumbs
const breadcrumbs = [
    { title: t('common.home'), href: '/dashboard' },
    { title: t('accounts.users'), href: '/users' },
    { title: t('accounts.inviteUser'), href: '/users/invite' },
]

// Stats cards
const statsCards = computed<StatsCard[]>(() => [
    {
        label: t('accounts.totalUsers'),
        value: (props.stats?.total ?? 0).toLocaleString('de-DE'),
        icon: Users,
        showIcon: true,
    },
    {
        label: t('accounts.activeUsers'),
        value: (props.stats?.active ?? 0).toLocaleString('de-DE'),
        icon: UserCheck,
        showIcon: true,
    },
    {
        label: t('accounts.inactiveUsers'),
        value: (props.stats?.inactive ?? 0).toLocaleString('de-DE'),
        icon: UserX,
        showIcon: true,
    },
    {
        label: t('accounts.pendingInvitations'),
        value: (props.stats?.pending_invitations ?? 0).toLocaleString('de-DE'),
        icon: MailOpenIcon,
        showIcon: true,
        clickable: true,
        onClick: openInvitationsDialog,
    },
])

// Computed v-models for form sections
const personalInfo = computed({
    get: () => ({
        firstName: values.value.firstName,
        lastName: values.value.lastName,
        email: values.value.email,
        position: values.value.position,
        locale: values.value.locale,
    }),
    set: (val) => {
        if (val.firstName !== values.value.firstName) setFieldValue('firstName', val.firstName)
        if (val.lastName !== values.value.lastName) setFieldValue('lastName', val.lastName)
        if (val.email !== values.value.email) setFieldValue('email', val.email)
        if (val.position !== values.value.position) setFieldValue('position', val.position)
        if (val.locale !== values.value.locale) setFieldValue('locale', val.locale)
    },
})

const accessPermissions = computed({
    get: () => ({
        departmentId: values.value.departmentId ?? null,
        roles: values.value.roles,
        workspaceIds: values.value.workspaceIds,
    }),
    set: (val) => {
        setFieldValue('departmentId', val.departmentId)
        setFieldValue('roles', val.roles)
        setFieldValue('workspaceIds', val.workspaceIds)
    },
})

const validity = computed({
    get: () => values.value.expiresInDays,
    set: (val) => setFieldValue('expiresInDays', val),
})

const leadsAccess = computed({
    get: () => ({
        accessToLeads: true, // Implicitly true when sales role is selected
        territoryIds: values.value.territoryIds || [],
    }),
    set: (val) => {
        setFieldValue('territoryIds', val.territoryIds)
    },
})

// Actions
const goToUserList = () => {
    router.visit('/users')
}

function openInvitationsDialog() {
    invitationsDialogOpen.value = true
}

const handleReset = () => {
    if (confirm(t('accounts.confirmResetForm'))) {
        resetForm()
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="t('accounts.inviteUser')" />

        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
            <header class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-3">
                    <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                        {{ t('accounts.inviteUser') }}
                    </h1>
                    <p class="max-w-2xl text-base text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.inviteUserDescription') }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <Button variant="outline"
                        class="h-11 gap-2 transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 hover:border-zinc-300 dark:hover:border-white/20 text-zinc-700 dark:text-zinc-300"
                        @click="goToUserList">
                        <Users class="h-4 w-4" />
                        {{ t('accounts.toUserList') }}
                    </Button>
                </div>
            </header>

            <!-- Stats Cards -->
            <UserStatsCards :cards="statsCards" />

            <!-- Main Form Grid -->
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-8 xl:grid-cols-[minmax(0,2.4fr)_minmax(320px,1fr)]">
                    <!-- Left Column - Form Sections -->
                    <div class="space-y-6">
                        <InviteFormPersonalInfo v-model="personalInfo" :available-locales="['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka']" :errors="errors" />

                        <InviteFormAccessPermissions v-model="accessPermissions"
                            :available-departments="availableDepartments" :available-roles="availableRoles"
                            :available-workspaces="availableWorkspaces" :errors="errors" />

                        <InviteFormLeadsAccess
                            v-model="leadsAccess"
                            :available-regions="availableRegions"
                            :available-workspaces="availableWorkspaces"
                            :selected-roles="accessPermissions.roles"
                            :selected-workspace-ids="accessPermissions.workspaceIds"
                            :errors="errors"
                        />

                        <InviteFormValidity v-model="validity" :expiry-options="expiryOptions" :errors="errors" />
                    </div>

                    <!-- Right Column - Summary Sidebar -->
                    <InviteFormSummary :form-data="values" :available-departments="availableDepartments"
                        :available-workspaces="availableWorkspaces" />
                </div>

                <!-- Form Actions -->
                <div
                    class="flex flex-col gap-3 rounded-2xl border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">
                        {{ t('accounts.formSavedDescription') }}
                    </p>
                    <div class="flex gap-3">
                        <Button type="button" variant="outline"
                            class="transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 hover:border-zinc-300 dark:hover:border-white/20 text-zinc-700 dark:text-zinc-300"
                            @click="handleReset">
                            {{ t('accounts.resetForm') }}
                        </Button>
                        <Button type="submit"
                            class="gap-2 bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90 shadow-lg shadow-zinc-900/20 dark:shadow-white/10 transition-all hover:shadow-xl hover:shadow-zinc-900/30 dark:hover:shadow-white/20">
                            <UserPlusIcon class="h-4 w-4" />
                            {{ t('accounts.sendInvitation') }}
                        </Button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Dialogs -->
        <OpenInvitationsDialog v-model:open="invitationsDialogOpen" :invitations="invitations" />
    </AppLayout>
</template>

