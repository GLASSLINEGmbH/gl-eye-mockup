<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { Card } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Skeleton } from '@/shared/components/ui/skeleton';
import { ScrollArea, ScrollBar } from '@/shared/components/ui/scroll-area';
import { useInitials } from '@/shared/composables/useInitials';
import { useI18n } from 'vue-i18n';
import type { ContactPartner } from '@/ContactPartners/Types';
import {
    ArrowDown,
    ArrowRight,
    ArrowUp,
    ArrowUpDown,
    Loader2,
    Mail,
    Phone,
    Trash2,
    Users,
    Pencil,
} from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useI18n();
const { getInitials } = useInitials();

interface Props {
    partners: ContactPartner[];
    loading?: boolean;
    sortBy?: string;
    sortDirection?: 'asc' | 'desc';
    deletingId?: number | null;
    canUpdate?: boolean;
    canDelete?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    loading: false,
    sortBy: undefined,
    sortDirection: 'asc',
    deletingId: null,
    canUpdate: false,
    canDelete: false,
});

const emit = defineEmits<{
    'sort-change': [column: string];
    'edit': [partner: ContactPartner];
    'delete': [partner: ContactPartner];
    'view': [partner: ContactPartner];
}>();

const columns = computed(() => [
    { key: 'name', label: t('common.name') },
    { key: 'title', label: t('accounts.title') },
    { key: 'email', label: t('auth.email') },
    { key: 'phone', label: t('accounts.phone') },
]);

const isSorted = (key: string) => props.sortBy === key;

const sortIcon = computed(() => ({
    asc: ArrowUp,
    desc: ArrowDown,
}));

const handleSort = (column: string) => {
    emit('sort-change', column);
};

const handleEdit = (event: Event, partner: ContactPartner) => {
    event.stopPropagation();
    emit('edit', partner);
};

const handleClick = (partner: ContactPartner) => {
    emit('view', partner);
};

const handleDelete = (event: Event, partner: ContactPartner) => {
    event.stopPropagation();
    emit('delete', partner);
};
</script>

<template>
    <Card
        class="h-full border-zinc-200 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg flex flex-col overflow-hidden">
        <ScrollArea class="h-full w-full">
            <div class="min-w-full inline-block align-middle">
                <table class="w-full text-sm text-left">
                    <thead
                        class="text-xs text-zinc-500 uppercase bg-zinc-50/50 dark:bg-white/5 sticky top-0 z-10 backdrop-blur-md">
                        <tr class="border-b border-zinc-200 dark:border-white/5">
                            <th v-for="column in columns" :key="column.key"
                                class="h-10 px-8 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0 w-[100px]"
                                :class="{ 'min-w-[250px]': column.key === 'name', 'min-w-[200px]': column.key !== 'name' }">
                                <Button variant="ghost" size="sm"
                                    class="-mx-3 flex items-center gap-2 px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 hover:text-white hover:bg-white/5 transition-all"
                                    @click="handleSort(column.key)">
                                    <span>{{ column.label }}</span>
                                    <component
                                        :is="isSorted(column.key) ? sortIcon[sortDirection ?? 'asc'] : ArrowUpDown"
                                        class="h-3 w-3 transition-transform"
                                        :class="{ 'text-white': isSorted(column.key), 'text-zinc-600': !isSorted(column.key) }" />
                                </Button>
                            </th>
                            <th
                                class="h-10 px-8 text-right align-middle text-[10px] font-bold uppercase tracking-wider text-zinc-400">
                                {{ t('common.actions') }}
                            </th>
                        </tr>
                    </thead>

                    <tbody v-if="!loading" class="divide-y divide-zinc-100 dark:divide-white/5">
                        <template v-if="partners.length">
                            <tr v-for="(partner, index) in partners" :key="partner.id"
                                class="group transition-colors hover:bg-zinc-50/50 dark:hover:bg-white/5 cursor-pointer"
                                @click="handleClick(partner)">
                                <td class="px-8 py-5 align-middle">
                                    <div class="flex items-center gap-3.5">
                                        <Avatar
                                            class="h-9 w-9 border border-zinc-200 dark:border-white/10 shadow-sm transition-all group-hover:border-zinc-300 dark:group-hover:border-white/20">
                                            <AvatarImage v-if="partner.imageUrl" :src="partner.imageUrl"
                                                :alt="partner.name" />
                                            <AvatarFallback
                                                class="bg-zinc-100 dark:bg-zinc-800 text-xs font-bold text-zinc-600 dark:text-zinc-300">
                                                {{ getInitials(partner.name) }}
                                            </AvatarFallback>
                                        </Avatar>
                                        <div class="space-y-0.5">
                                            <p
                                                class="text-sm font-bold text-zinc-900 dark:text-white transition-colors group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                                {{ partner.name }}
                                            </p>
                                            <p v-if="partner.title" class="text-xs font-medium text-zinc-500">
                                                {{ partner.title }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-8 py-5 align-middle">
                                    <span v-if="partner.title" class="text-sm text-zinc-300">{{ partner.title }}</span>
                                    <span v-else class="text-sm text-zinc-600">—</span>
                                </td>

                                <td class="px-8 py-5 align-middle">
                                    <div v-if="partner.email"
                                        class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-700 dark:group-hover:text-zinc-200 transition-colors whitespace-nowrap">
                                        <div
                                            class="flex h-6 w-6 items-center justify-center rounded-md bg-zinc-100 dark:bg-white/5 text-zinc-500">
                                            <Mail class="h-3 w-3" />
                                        </div>
                                        <span class="whitespace-nowrap">{{ partner.email }}</span>
                                    </div>
                                    <span v-else class="text-sm text-zinc-600">—</span>
                                </td>

                                <td class="px-8 py-5 align-middle">
                                    <div v-if="partner.phone"
                                        class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-700 dark:group-hover:text-zinc-200 transition-colors whitespace-nowrap">
                                        <div
                                            class="flex h-6 w-6 items-center justify-center rounded-md bg-zinc-100 dark:bg-white/5 text-zinc-500">
                                            <Phone class="h-3 w-3" />
                                        </div>
                                        <span class="whitespace-nowrap">{{ partner.phone }}</span>
                                    </div>
                                    <span v-else class="text-sm text-zinc-600">—</span>
                                </td>

                                <td class="px-8 py-5 align-middle text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Button v-if="canDelete" variant="ghost" size="icon"
                                            class="h-8 w-8 text-zinc-500 hover:bg-red-500/10 hover:text-red-400 transition-colors"
                                            :disabled="deletingId !== null" @click="handleDelete($event, partner)">
                                            <Loader2 v-if="deletingId === partner.id" class="h-4 w-4 animate-spin" />
                                            <Trash2 v-else class="h-4 w-4" />
                                        </Button>
                                        <Button v-if="canUpdate" variant="ghost" size="icon"
                                            class="h-8 w-8 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-white/10 hover:text-zinc-900 dark:hover:text-white transition-colors"
                                            @click="handleEdit($event, partner)">
                                            <Pencil class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr v-else>
                            <td colspan="5" class="p-4 align-middle h-24 text-center">
                                <div class="flex h-32 flex-col items-center justify-center gap-2 text-center">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-900/50">
                                        <Users class="h-6 w-6 text-zinc-400 dark:text-zinc-500" />
                                    </div>
                                    <h3 class="mt-2 text-lg font-bold text-zinc-900 dark:text-white">
                                        {{ t('contactPartners.empty.noContactPartnersFound') }}
                                    </h3>
                                </div>
                            </td>
                        </tr>
                    </tbody>

                    <tbody v-else>
                        <tr v-for="index in 6" :key="index" class="border-b border-zinc-100 dark:border-white/5">
                            <td class="px-8 py-5 align-middle">
                                <div class="flex items-center gap-3">
                                    <Skeleton class="h-9 w-9 rounded-full bg-zinc-100 dark:bg-zinc-800" />
                                    <div class="space-y-2">
                                        <Skeleton class="h-3.5 w-36 bg-zinc-100 dark:bg-zinc-800" />
                                        <Skeleton class="h-3 w-20 bg-zinc-100 dark:bg-zinc-800" />
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 align-middle">
                                <Skeleton class="h-3.5 w-32 bg-zinc-100 dark:bg-zinc-800" />
                            </td>
                            <td class="px-8 py-5 align-middle">
                                <Skeleton class="h-3.5 w-48 bg-zinc-100 dark:bg-zinc-800" />
                            </td>
                            <td class="px-8 py-5 align-middle">
                                <Skeleton class="h-3.5 w-32 bg-zinc-100 dark:bg-zinc-800" />
                            </td>
                            <td class="px-8 py-5 align-middle text-right">
                                <Skeleton class="ml-auto h-8 w-8 rounded-full bg-zinc-100 dark:bg-zinc-800" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <ScrollBar orientation="horizontal" />
        </ScrollArea>
    </Card>
</template>
