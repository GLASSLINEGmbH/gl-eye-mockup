<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card'
import { Badge } from '@/shared/components/ui/badge'
import { Button } from '@/shared/components/ui/button'
import { Mail, Briefcase, Globe2, Shield } from 'lucide-vue-next'
import type { User } from '../Types'

const { t } = useI18n()

defineProps<{
    users: User[]
    loading?: boolean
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
</script>

<template>
    <div v-if="loading" class="flex items-center justify-center py-24">
        <div class="flex flex-col items-center gap-3">
            <div class="h-8 w-8 animate-spin rounded-full border-4 border-primary/30 border-t-primary"></div>
            <div class="text-sm text-muted-foreground">
                {{ t('common.loading') }}...
            </div>
        </div>
    </div>

    <div v-else-if="users.length === 0"
        class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border/60 py-24">
        <p class="text-muted-foreground">{{ t('accounts.noUsersFound') }}</p>
    </div>

    <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <Card v-for="(user, index) in users" :key="user.id"
            class="group relative overflow-hidden border border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl transition-all duration-300 hover:scale-[1.02] hover:border-purple-500/30 dark:hover:border-purple-500/30 hover:shadow-lg hover:shadow-purple-500/10"
            :style="{ animationDelay: `${index * 30}ms` }">
            <div
                class="absolute top-0 right-0 h-32 w-32 translate-x-8 -translate-y-8 rounded-full bg-purple-500/5 transition-all duration-500 group-hover:scale-150 group-hover:bg-purple-500/10">
            </div>
            <CardHeader class="relative pb-3">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <CardTitle class="text-lg">
                            <Link :href="`/users/${user.id}`"
                                class="hover:text-purple-600 dark:hover:text-purple-400 hover:underline">
                                {{ user.first_name }} {{ user.last_name }}
                            </Link>
                        </CardTitle>
                        <div class="mt-2 flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400">
                            <Mail class="h-3.5 w-3.5" />
                            <span class="truncate">{{ user.email }}</span>
                        </div>
                    </div>
                    <Badge :variant="getStatusBadgeVariant(user.status)" class="shrink-0">
                        {{ user.status }}
                    </Badge>
                </div>
            </CardHeader>
            <CardContent class="relative space-y-3">
                <div v-if="user.position" class="flex items-center gap-2 text-sm">
                    <Briefcase class="h-3.5 w-3.5 text-zinc-500 dark:text-zinc-400" />
                    <span class="text-zinc-900 dark:text-white">{{ user.position }}</span>
                </div>

                <div v-if="(user.workspaces || []).length > 0" class="space-y-1.5">
                    <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                        <Globe2 class="h-3.5 w-3.5" />
                        <span>{{ t('accounts.workspaces') }}</span>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <Badge v-for="workspace in (user.workspaces || []).slice(0, 3)" :key="workspace.id"
                            variant="outline"
                            class="text-xs border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400">
                            {{ workspace.code }}
                        </Badge>
                        <Badge v-if="(user.workspaces || []).length > 3" variant="outline"
                            class="text-xs border-zinc-200 dark:border-white/10 bg-zinc-100 dark:bg-white/5 text-zinc-600 dark:text-zinc-400">
                            +{{ (user.workspaces || []).length - 3 }}
                        </Badge>
                    </div>
                </div>

                <div v-if="user.roles.length > 0" class="space-y-1.5">
                    <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                        <Shield class="h-3.5 w-3.5" />
                        <span>{{ t('accounts.roles') }}</span>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <Badge v-for="role in user.roles.slice(0, 2)" :key="role" variant="secondary"
                            class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                            {{ formatRole(role) }}
                        </Badge>
                        <Badge v-if="user.roles.length > 2" variant="secondary"
                            class="text-xs bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                            +{{ user.roles.length - 2 }}
                        </Badge>
                    </div>
                </div>

                <div class="pt-2">
                    <Button variant="ghost" size="sm"
                        class="w-full hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-400"
                        as-child>
                        <Link :href="`/users/${user.id}`">
                            {{ t('common.viewDetails') }}
                        </Link>
                    </Button>
                </div>
            </CardContent>
        </Card>
    </div>
</template>

