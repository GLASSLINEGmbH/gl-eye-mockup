<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/shared/components/ui/button'
import { UserPlusIcon, MailOpenIcon, Users, UserCheck, UserX, LayoutGrid, LayoutList } from 'lucide-vue-next'
import {
    UserStatsCards,
    OpenInvitationsDialog,
    UsersTable,
    UserCardGrid,
} from '@/Users/Components'
import type { User, PaginatedUsers, UserFilters, Invitation, UserStats } from '@/Users/Types'
import type { StatsCard } from '@/Users/Components/UserStatsCards.vue'

const { t } = useI18n()

interface Props {
    users: PaginatedUsers
    filters: UserFilters
    stats?: UserStats
    invitations?: Invitation[]
    availableRoles: string[]
    availableStatuses: string[]
    availablePositions: string[]
    can: {
        create: boolean
        manage: boolean
    }
}

const props = defineProps<Props>()

// State - load view preference from localStorage
const STORAGE_KEY = 'users-view-preference'
const storedView = localStorage.getItem(STORAGE_KEY) as 'table' | 'cards' | null
const view = ref<'table' | 'cards'>(storedView || 'table')
const invitationsDialogOpen = ref(false)
const searchLoading = ref(false)

// Save view preference to localStorage whenever it changes
watch(view, (newView) => {
    localStorage.setItem(STORAGE_KEY, newView)
})

// Breadcrumbs
const breadcrumbs = [
    { title: t('common.home'), href: '/dashboard' },
    { title: t('accounts.users'), href: '/users' },
]


// Stats Cards - handle deferred loading with safe defaults
const statsCards = computed<StatsCard[]>(() => [
    {
        label: t('accounts.totalUsers'),
        value: (props.stats?.total ?? 0).toLocaleString('de-DE'),
        helper: t('accounts.allRegisteredUsers'),
        icon: Users,
    },
    {
        label: t('accounts.activeUsers'),
        value: (props.stats?.active ?? 0).toLocaleString('de-DE'),
        helper: t('accounts.currentlyActive'),
        icon: UserCheck,
    },
    {
        label: t('accounts.inactiveUsers'),
        value: (props.stats?.inactive ?? 0).toLocaleString('de-DE'),
        helper: t('accounts.temporarilyDisabled'),
        icon: UserX,
    },
    {
        label: t('accounts.pendingInvitations'),
        value: (props.stats?.pending_invitations ?? 0).toLocaleString('de-DE'),
        helper: t('accounts.awaitingAcceptance'),
        icon: MailOpenIcon,
        clickable: true,
        onClick: () => openInvitationsDialog(),
    },
])

// Actions
const goToInvite = () => {
    router.visit('/users/invite')
}

const openInvitationsDialog = () => {
    invitationsDialogOpen.value = true
}

const handleSort = (field: string) => {
    const currentDirection = props.filters.sort_direction || 'asc'
    const newDirection = props.filters.sort_by === field && currentDirection === 'asc' ? 'desc' : 'asc'

    router.visit('/users', {
        data: {
            ...props.filters,
            sort_by: field,
            sort_direction: newDirection,
        },
        preserveState: true,
        preserveScroll: true,
    })
}

// Pagination
const meta = computed(() => ({
    page: props.users.current_page,
    total_pages: props.users.last_page,
    total: props.users.total,
    from: props.users.from,
    to: props.users.to,
}))

const canGoPrev = () => meta.value.page > 1
const canGoNext = () => meta.value.page < meta.value.total_pages

const goToPrev = () => {
    if (!canGoPrev()) return
    router.visit('/users', {
        data: { ...props.filters, page: meta.value.page - 1 },
        preserveState: true,
    })
}

const goToNext = () => {
    if (!canGoNext()) return
    router.visit('/users', {
        data: { ...props.filters, page: meta.value.page + 1 },
        preserveState: true,
    })
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head :title="t('accounts.users')" />

        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">
            <header class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-3">
                    <h1 class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl">
                        {{ t('accounts.userOverview') }}
                    </h1>
                    <p class="max-w-2xl text-base text-muted-foreground">
                        {{ t('accounts.userOverviewDescription') }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div
                        class="flex items-center justify-center rounded-full border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 px-4 py-2 text-xs font-bold text-zinc-600 dark:text-zinc-400">
                        {{ meta.total.toLocaleString('de-DE') }}
                        {{ t('accounts.totalUsers') }}
                    </div>
                    <Button variant="outline"
                        class="h-11 gap-2 transition-all bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10 hover:border-zinc-300 dark:hover:border-white/20 text-zinc-700 dark:text-zinc-300"
                        @click="openInvitationsDialog">
                        <MailOpenIcon class="h-4 w-4" />
                        {{ t('accounts.openInvitations') }}
                    </Button>
                    <Button v-if="can.create"
                        class="h-11 gap-2 bg-zinc-900 dark:bg-white text-white dark:text-black hover:bg-zinc-800 dark:hover:bg-white/90 shadow-lg shadow-zinc-900/20 dark:shadow-white/10 transition-all hover:shadow-xl hover:shadow-zinc-900/30 dark:hover:shadow-white/20"
                        @click="goToInvite">
                        <UserPlusIcon class="h-4 w-4" />
                        {{ t('accounts.addUser') }}
                    </Button>
                </div>
            </header>

            <UserStatsCards :cards="statsCards" />

            <!-- View Toggle -->
            <div class="flex items-center justify-end">
                <div
                    class="flex items-center gap-1 rounded-lg border border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 p-1">
                    <Button variant="ghost" size="sm" :class="[
                        'h-8 gap-2 hover:bg-white/50 dark:hover:bg-zinc-800/50',
                        view === 'table' ? 'bg-white dark:bg-zinc-900 shadow-sm text-zinc-900 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'
                    ]" @click="view = 'table'">
                        <LayoutList class="h-4 w-4" />
                        <span class="hidden sm:inline">{{ t('common.list') }}</span>
                    </Button>
                    <Button variant="ghost" size="sm" :class="[
                        'h-8 gap-2 hover:bg-white/50 dark:hover:bg-zinc-800/50',
                        view === 'cards' ? 'bg-white dark:bg-zinc-900 shadow-sm text-zinc-900 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'
                    ]" @click="view = 'cards'">
                        <LayoutGrid class="h-4 w-4" />
                        <span class="hidden sm:inline">{{ t('common.grid') }}</span>
                    </Button>
                </div>
            </div>

            <!-- Table View -->
            <UsersTable v-if="view === 'table'" :users="users.data" :loading="searchLoading" :sort-by="filters.sort_by"
                :sort-direction="filters.sort_direction" @sort-change="handleSort" />

            <!-- Card View -->
            <UserCardGrid v-else :users="users.data" :loading="searchLoading" /> <!-- Pagination -->
            <div
                class="flex flex-col gap-4 rounded-2xl border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-4 shadow-sm sm:flex-row sm:items-center sm:justify-end">
                <div class="flex items-center gap-2">
                    <Button variant="outline" size="sm" :disabled="!canGoPrev()" @click="goToPrev"
                        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10">
                        {{ t('common.previous') }}
                    </Button>
                    <div class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                        <span>{{ t('common.page') }}</span>
                        <span class="font-bold text-zinc-900 dark:text-white">{{
                            meta.page
                            }}</span>
                        <span>{{ t('common.of') }}
                            {{ meta.total_pages || 1 }}</span>
                    </div>
                    <Button variant="outline" size="sm" :disabled="!canGoNext()" @click="goToNext"
                        class="bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10 hover:bg-zinc-100 dark:hover:bg-white/10">
                        {{ t('common.next') }}
                    </Button>
                </div>
            </div>

            <OpenInvitationsDialog v-model:open="invitationsDialogOpen" :invitations="invitations || []" />
        </div>
    </AppLayout>
</template>

