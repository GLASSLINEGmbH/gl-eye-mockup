<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { Card } from '@/shared/components/ui/card'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/shared/components/ui/table'
import { Badge } from '@/shared/components/ui/badge'
import { Button } from '@/shared/components/ui/button'
import { ArrowUp, ArrowDown } from 'lucide-vue-next'
import type { User } from '../Types'

const { t } = useI18n()

const props = defineProps<{
    users: User[]
    loading?: boolean
    sortBy?: string
    sortDirection?: 'asc' | 'desc'
}>()

const emit = defineEmits<{
    sortChange: [field: string]
}>()

const formatRole = (role: string) => {
    return role
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase())
}

const getStatusBadgeVariant = (status: string) => {
    switch (status) {
        case 'active':
            return 'default'
        case 'inactive':
            return 'secondary'
        case 'suspended':
            return 'destructive'
        default:
            return 'outline'
    }
}

const handleSort = (field: string) => {
    emit('sortChange', field)
}
</script>

<template>
    <Card
        class="border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <div v-if="loading" class="flex items-center justify-center py-24">
            <div class="flex flex-col items-center gap-3">
                <div class="h-8 w-8 animate-spin rounded-full border-4 border-purple-500/30 border-t-purple-500">
                </div>
                <div class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ t('common.loading') }}...
                </div>
            </div>
        </div>

        <Table v-else>
            <TableHeader>
                <TableRow class="border-zinc-200 dark:border-white/10 hover:bg-transparent">
                    <TableHead>
                        <button
                            class="flex items-center gap-1 hover:text-purple-600 dark:hover:text-purple-400 text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs"
                            @click="handleSort('name')">
                            {{ t('accounts.name') }}
                            <ArrowUp v-if="sortBy === 'name' && sortDirection === 'asc'" class="h-3 w-3" />
                            <ArrowDown v-else-if="sortBy === 'name' && sortDirection === 'desc'" class="h-3 w-3" />
                        </button>
                    </TableHead>
                    <TableHead>
                        <button
                            class="flex items-center gap-1 hover:text-purple-600 dark:hover:text-purple-400 text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs"
                            @click="handleSort('email')">
                            {{ t('accounts.email') }}
                            <ArrowUp v-if="sortBy === 'email' && sortDirection === 'asc'" class="h-3 w-3" />
                            <ArrowDown v-else-if="sortBy === 'email' && sortDirection === 'desc'" class="h-3 w-3" />
                        </button>
                    </TableHead>
                    <TableHead class="text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs">
                        {{ t('accounts.roles') }}</TableHead>
                    <TableHead class="text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs">
                        {{ t('common.status') }}</TableHead>
                    <TableHead class="text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs">
                        {{ t('accounts.workspaces') }}</TableHead>
                    <TableHead class="text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs">
                        {{ t('accounts.position') }}</TableHead>
                    <TableHead
                        class="text-right text-zinc-500 dark:text-zinc-400 font-bold uppercase tracking-wider text-xs">
                        {{ t('common.actions') }}</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-if="users.length === 0" class="hover:bg-transparent border-zinc-200 dark:border-white/10">
                    <TableCell colspan="7" class="h-32 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <p class="text-zinc-500 dark:text-zinc-400">
                                {{ t('accounts.noUsersFound') }}
                            </p>
                        </div>
                    </TableCell>
                </TableRow>
                <TableRow v-for="user in users" :key="user.id"
                    class="group transition-colors hover:bg-zinc-50/50 dark:hover:bg-white/5 border-zinc-200 dark:border-white/10">
                    <TableCell>
                        <Link :href="`/users/${user.id}`"
                            class="font-medium text-zinc-900 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 hover:underline">
                            {{ user.first_name }} {{ user.last_name }}
                        </Link>
                    </TableCell>
                    <TableCell class="text-zinc-600 dark:text-zinc-400">
                        {{ user.email }}
                    </TableCell>
                    <TableCell>
                        <div class="flex flex-wrap gap-1">
                            <Badge v-for="role in user.roles" :key="role" variant="secondary"
                                class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                                {{ formatRole(role) }}
                            </Badge>
                        </div>
                    </TableCell>
                    <TableCell>
                        <Badge :variant="getStatusBadgeVariant(user.status)">
                            {{ user.status }}
                        </Badge>
                    </TableCell>
                    <TableCell>
                        <div class="flex flex-wrap gap-1">
                            <Badge v-for="workspace in (user.workspaces || []).slice(0, 2)" :key="workspace.id"
                                variant="outline"
                                class="text-xs border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400">
                                {{ workspace.code }}
                            </Badge>
                            <Badge v-if="(user.workspaces || []).length > 2" variant="outline"
                                class="text-xs border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400">
                                +{{ (user.workspaces || []).length - 2 }}
                            </Badge>
                        </div>
                    </TableCell>
                    <TableCell class="text-zinc-600 dark:text-zinc-400">
                        {{ user.position || '-' }}
                    </TableCell>
                    <TableCell class="text-right">
                        <Button variant="ghost" size="sm" as-child
                            class="hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
                            <Link :href="`/users/${user.id}`">
                                {{ t('common.view') }}
                            </Link>
                        </Button>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </Card>
</template>

